#!/usr/bin/env python3
"""Convert the Tankless source pages to editable Gutenberg content."""

from __future__ import annotations

import argparse
import base64
import html
import json
import re
import subprocess
from dataclasses import dataclass, field
from html.parser import HTMLParser
from pathlib import Path
from typing import TypeAlias


ROOT = Path(__file__).resolve().parents[4]
VOID_TAGS = {
    "area", "base", "br", "col", "embed", "hr", "img", "input", "link",
    "meta", "param", "source", "track", "wbr",
}
INLINE_TAGS = {
    "a", "abbr", "b", "br", "cite", "code", "del", "em", "i", "mark",
    "q", "s", "small", "span", "strong", "sub", "sup", "time", "u",
}
INTERACTIVE_DATA = {
    "data-accordion", "data-autoplay", "data-bg-video", "data-calc",
    "data-component", "data-flow", "data-posts-carousel", "data-race",
    "data-region", "data-tabs", "data-tap", "data-testimonials",
    "data-validate", "data-video-showcase",
}


@dataclass
class Element:
    tag: str
    attrs: dict[str, str | None] = field(default_factory=dict)
    children: list[Element | str] = field(default_factory=list)


class FragmentParser(HTMLParser):
    def __init__(self) -> None:
        super().__init__(convert_charrefs=False)
        self.root = Element("root")
        self.stack = [self.root]

    def handle_starttag(self, tag: str, attrs: list[tuple[str, str | None]]) -> None:
        node = Element(tag, dict(attrs))
        self.stack[-1].children.append(node)
        if tag not in VOID_TAGS:
            self.stack.append(node)

    def handle_startendtag(self, tag: str, attrs: list[tuple[str, str | None]]) -> None:
        self.stack[-1].children.append(Element(tag, dict(attrs)))

    def handle_endtag(self, tag: str) -> None:
        for index in range(len(self.stack) - 1, 0, -1):
            if self.stack[index].tag == tag:
                del self.stack[index:]
                return

    def handle_data(self, data: str) -> None:
        self.stack[-1].children.append(data)

    def handle_entityref(self, name: str) -> None:
        self.stack[-1].children.append(f"&{name};")

    def handle_charref(self, name: str) -> None:
        self.stack[-1].children.append(f"&#{name};")

    def handle_comment(self, data: str) -> None:
        return


TreeNode: TypeAlias = Element | str


def block(name: str, attrs: dict[str, object] | None, content: str) -> str:
    opening = f"<!-- wp:{name}"
    if attrs:
        opening += " " + json.dumps(attrs, ensure_ascii=False, separators=(",", ":"))
    return f"{opening} -->\n{content}\n<!-- /wp:{name} -->"


def marker(name: str, value: str) -> str:
    payload = base64.urlsafe_b64encode(f"{name}\0{value}".encode()).decode().rstrip("=")
    return f"tkmeta-{payload}"


def attr_markup(name: str, value: str | None) -> str:
    if value is None:
        return f" {name}"
    return f' {name}="{html.escape(value, quote=True)}"'


def serialize(node: TreeNode) -> str:
    if isinstance(node, str):
        return node
    attrs = "".join(attr_markup(name, value) for name, value in node.attrs.items())
    if node.tag in VOID_TAGS:
        return f"<{node.tag}{attrs} />"
    return f"<{node.tag}{attrs}>" + "".join(serialize(child) for child in node.children) + f"</{node.tag}>"


def class_names(node: Element) -> list[str]:
    return (node.attrs.get("class") or "").split()


def block_attrs(
    node: Element,
    *,
    anchor: bool = True,
) -> dict[str, object]:
    classes = class_names(node)
    attrs: dict[str, object] = {}
    if anchor and node.attrs.get("id"):
        attrs["anchor"] = node.attrs["id"]

    for name, value in node.attrs.items():
        if name in {"class", "id"}:
            continue
        classes.append(marker(name, "" if value is None else value))

    if classes:
        attrs["className"] = " ".join(dict.fromkeys(classes))
    return attrs


def interactive(node: Element) -> bool:
    if node.tag in {"button", "canvas", "form", "input", "select", "svg", "table", "textarea", "video"}:
        return True
    return any(name in INTERACTIVE_DATA for name in node.attrs)


def inline(node: TreeNode) -> bool:
    return isinstance(node, str) or (isinstance(node, Element) and node.tag in INLINE_TAGS)


def paragraph(content: str, attrs: dict[str, object] | None = None) -> str:
    block_attrs_json = attrs or None
    class_name = str((attrs or {}).get("className", ""))
    class_attr = f' class="{html.escape(class_name, quote=True)}"' if class_name else ""
    anchor_attr = f' id="{html.escape(str(attrs["anchor"]), quote=True)}"' if attrs and attrs.get("anchor") else ""
    return block("paragraph", block_attrs_json, f"<p{class_attr}{anchor_attr}>{content}</p>")


def heading(node: Element) -> str:
    level = int(node.tag[1])
    attrs = block_attrs(node)
    attrs["level"] = level
    classes = "wp-block-heading"
    if attrs.get("className"):
        classes += " " + str(attrs["className"])
    anchor_attr = f' id="{html.escape(str(attrs["anchor"]), quote=True)}"' if attrs.get("anchor") else ""
    content = "".join(serialize(child) for child in node.children)
    return block("heading", attrs, f"<h{level} class=\"{html.escape(classes, quote=True)}\"{anchor_attr}>{content}</h{level}>")


def image_block(node: Element, figure: Element | None = None) -> str:
    source = node.attrs
    fig = figure or node
    attrs = {
        "sizeSlug": "full",
        "linkDestination": "none",
    }
    attrs.update(block_attrs(fig))
    class_names = str(attrs.get("className", "")).split()
    class_names.extend(
        marker(name, "" if value is None else value)
        for name, value in source.items()
        if name not in {"src", "alt", "class"}
    )
    if class_names:
        attrs["className"] = " ".join(dict.fromkeys(class_names))
    classes = ["wp-block-image", "size-full"]
    if attrs.get("className"):
        classes.append(str(attrs["className"]))
    image = "<img" + attr_markup("src", source.get("src")) + attr_markup("alt", source.get("alt", "")) + " />"
    caption = ""
    if figure:
        captions = [child for child in figure.children if isinstance(child, Element) and child.tag == "figcaption"]
        if captions:
            caption_text = "".join(serialize(child) for child in captions[0].children)
            attrs["caption"] = caption_text
            caption = f'<figcaption class="wp-element-caption">{caption_text}</figcaption>'
    return block("image", attrs, f'<figure class="{html.escape(" ".join(classes), quote=True)}">{image}{caption}</figure>')


def list_block(node: Element) -> str:
    attrs = block_attrs(node)
    if node.tag == "ol":
        attrs["ordered"] = True
    if node.attrs.get("start"):
        attrs["start"] = int(node.attrs["start"])
    classes = ["wp-block-list"]
    if attrs.get("className"):
        classes.append(str(attrs["className"]))
    items: list[str] = []
    for child in node.children:
        if not isinstance(child, Element) or child.tag != "li":
            continue
        item_attrs = block_attrs(child, anchor=False)
        item_classes = str(item_attrs.get("className", ""))
        item_class_attr = f' class="{html.escape(item_classes, quote=True)}"' if item_classes else ""
        item_content = convert_children(child.children)
        items.append(block("list-item", item_attrs or None, f"<li{item_class_attr}>{item_content}</li>"))
    tag = node.tag
    return block("list", attrs, f'<{tag} class="{html.escape(" ".join(classes), quote=True)}">' + "".join(items) + f"</{tag}>")


def button_block(node: Element) -> str:
    attrs = block_attrs(node)
    class_name = str(attrs.get("className", ""))
    attrs["className"] = " ".join(part for part in [class_name, "tkmeta-button"] if part)
    target = node.attrs.get("target")
    if target:
        attrs["linkTarget"] = target
    wrapper_classes = "wp-block-button"
    if attrs.get("className"):
        wrapper_classes += " " + str(attrs["className"])

    link_attrs = ' class="wp-block-button__link wp-element-button"'
    if node.attrs.get("href") is not None:
        link_attrs += attr_markup("href", node.attrs["href"])
    if target:
        link_attrs += attr_markup("target", target)
    if node.attrs.get("rel"):
        link_attrs += attr_markup("rel", node.attrs["rel"])
    content = "".join(serialize(child) for child in node.children)
    return block(
        "button",
        attrs or None,
        f'<div class="{html.escape(wrapper_classes, quote=True)}"><a{link_attrs}>{content}</a></div>',
    )


def buttons_block(node: Element) -> str | None:
    children = [child for child in node.children if not (isinstance(child, str) and not child.strip())]
    if not children or any(
        not isinstance(child, Element)
        or child.tag != "a"
        or not any(name in class_names(child) for name in {"btn", "btn--primary", "btn--ghost", "btn--white"})
        for child in children
    ):
        return None

    attrs = block_attrs(node)
    wrapper_class = "wp-block-buttons"
    if attrs.get("className"):
        wrapper_class += " " + str(attrs["className"])
    content = "".join(button_block(child) for child in children if isinstance(child, Element))
    return block("buttons", attrs or None, f'<div class="{html.escape(wrapper_class, quote=True)}">{content}</div>')


def group_block(node: Element) -> str:
    attrs = block_attrs(node)
    tag = node.tag if node.tag in {"aside", "footer", "header", "main", "section"} else "div"
    if node.tag == "section":
        attrs["align"] = "full"
        attrs["className"] = " ".join(
            class_name
            for class_name in str(attrs.get("className", "")).split()
            if class_name != "alignfull"
        )
    classes = str(attrs.get("className", "")).split()
    class_attr = "wp-block-group"
    if attrs.get("align") == "full":
        class_attr += " alignfull"
    if classes:
        class_attr += " " + " ".join(classes)
    attrs["tagName"] = tag
    attrs["layout"] = {"type": "default"}
    anchor_attr = f' id="{html.escape(str(attrs["anchor"]), quote=True)}"' if attrs.get("anchor") else ""
    return block("group", attrs, f'<{tag} class="{html.escape(class_attr, quote=True)}"{anchor_attr}>{convert_children(node.children)}</{tag}>')


def convert_node(node: Element) -> str:
    if node.tag == "tk-shared-section":
        return f"<!-- TANKLESS_SHARED:{node.attrs.get('name', '')} -->"
    if interactive(node):
        return block("html", None, serialize(node))
    if node.tag in {f"h{level}" for level in range(1, 7)}:
        return heading(node)
    if node.tag == "p":
        return paragraph("".join(serialize(child) for child in node.children), block_attrs(node))
    if node.tag in {"ul", "ol"}:
        return list_block(node)
    if node.tag == "img":
        return image_block(node)
    if node.tag == "figure":
        images = [child for child in node.children if isinstance(child, Element) and child.tag == "img"]
        other = [
            child
            for child in node.children
            if not (isinstance(child, str) and not child.strip())
            and not (isinstance(child, Element) and child.tag in {"figcaption", "img"})
        ]
        if len(images) == 1 and not other:
            return image_block(images[0], node)
        return block("html", None, serialize(node))
    if node.tag == "hr":
        attrs = block_attrs(node)
        classes = "wp-block-separator"
        if attrs.get("className"):
            classes += " " + str(attrs["className"])
        return block("separator", attrs or None, f'<hr class="{html.escape(classes, quote=True)}"/>')
    if node.tag in {"div", "section", "aside", "article", "header", "footer", "main", "nav"}:
        if "btn-row" in class_names(node):
            buttons = buttons_block(node)
            if buttons:
                return buttons
        return group_block(node)
    return block("html", None, serialize(node))


def convert_children(children: list[TreeNode]) -> str:
    output: list[str] = []
    inline_parts: list[str] = []

    def flush_inline() -> None:
        if inline_parts:
            content = "".join(inline_parts).strip()
            if content:
                output.append(paragraph(content))
            inline_parts.clear()

    for child in children:
        if isinstance(child, str):
            if child.strip():
                inline_parts.append(child)
            continue
        if isinstance(child, Element) and child.tag == "tk-shared-section":
            flush_inline()
            output.append(convert_node(child))
            continue
        if inline(child):
            inline_parts.append(serialize(child))
            continue
        if isinstance(child, Element) and child.tag == "a" and "btn" in class_names(child):
            flush_inline()
            output.append(block("buttons", None, '<div class="wp-block-buttons">' + button_block(child) + "</div>"))
            continue
        flush_inline()
        output.append(convert_node(child))

    flush_inline()
    return "".join(output)


def parse_fragment(source: str) -> Element:
    parser = FragmentParser()
    parser.feed(source)
    parser.close()
    return parser.root


def materialize(source: str, shared: dict[str, str]) -> str:
    source = re.sub(
        r"<!--\s*TANKLESS_(REVIEWS|UPDATES|CTA)\s*-->",
        lambda match: f'<tk-shared-section name="tk-{match.group(1).lower()}"></tk-shared-section>',
        source,
    )
    root = parse_fragment(source)
    content = convert_children(root.children)
    for key, block_markup in shared.items():
        content = content.replace(f"<!-- TANKLESS_SHARED:{key} -->", block_markup)
    if "TANKLESS_SHARED:" in content:
        raise RuntimeError("A shared section placeholder did not resolve.")
    return content


def load_sources(wp_path: Path) -> dict[str, object]:
    php = r'''
$site = 'Tankless\\Theme\\Modules\\Tankless\\Site';
$shared_class = 'Tankless\\Theme\\Modules\\Patterns\\SyncedSections';
$pages = [
    'home' => $site::reference_markup('index-content.html'),
    'homev2' => $site::reference_markup('main-content.html'),
    'installation' => $site::reference_page_markup('installation.html'),
    'repair' => $site::reference_page_markup('repair.html'),
    'maintenance' => $site::reference_page_markup('maintenance.html'),
    'about' => $site::reference_page_markup('about.html'),
];
$shared = [];
foreach (['tk-reviews', 'tk-updates', 'tk-cta'] as $key) {
    $shared[$key] = $shared_class::block($key);
}
echo wp_json_encode(['pages' => $pages, 'shared' => $shared], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
'''
    result = subprocess.run(
        ["wp", f"--path={wp_path}", "eval", php],
        check=True,
        capture_output=True,
        text=True,
    )
    return json.loads(result.stdout)


def main() -> None:
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--wp-path", type=Path, default=ROOT)
    parser.add_argument("--page", choices=["home", "homev2", "installation", "repair", "maintenance", "about"])
    parser.add_argument("--dry-run", action="store_true")
    parser.add_argument("--force", action="store_true", help="Replace existing page content.")
    args = parser.parse_args()

    data = load_sources(args.wp_path)
    sources = data["pages"]
    shared = data["shared"]
    for slug, source in sources.items():
        if args.page and slug != args.page:
            continue
        if slug in {"home", "homev2"} and "TANKLESS_CTA" not in source:
            source += '<tk-shared-section name="tk-cta"></tk-shared-section>'
        content = materialize(source, shared)
        page_ids = subprocess.run(
            ["wp", f"--path={args.wp_path}", "post", "list", "--post_type=page", f"--name={slug}", "--field=ID", "--format=ids"],
            check=True,
            capture_output=True,
            text=True,
        ).stdout.strip().split()
        if len(page_ids) != 1:
            raise RuntimeError(f"Expected one page named '{slug}', found {len(page_ids)}.")
        page_id = page_ids[0]
        existing = subprocess.run(
            ["wp", f"--path={args.wp_path}", "post", "get", page_id, "--field=post_content"],
            check=True,
            capture_output=True,
            text=True,
        ).stdout
        if "<!-- wp:tankless/" in existing:
            print(f"{slug}: skipped, the page is built from section blocks.")
            continue
        if existing.strip() and not args.force:
            raise RuntimeError(f"Page '{slug}' already has content; rerun with --force after backing it up.")

        encoded_content = base64.b64encode(content.encode()).decode()
        parsed = subprocess.run(
            ["wp", f"--path={args.wp_path}", "eval", f"$b=parse_blocks(base64_decode('{encoded_content}')); echo count($b);"],
            check=True,
            capture_output=True,
            text=True,
        ).stdout.strip()
        print(f"{slug}: {len(content)} chars, {parsed} top-level blocks")
        if args.dry_run:
            continue

        subprocess.run(
            ["wp", f"--path={args.wp_path}", "post", "update", page_id, f"--post_content={content}"],
            check=True,
        )


if __name__ == "__main__":
    main()
