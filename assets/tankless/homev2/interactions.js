/* =========================================================
   Home v2 interactions. Loaded after main.js on homev2.html,
   and uses its helpers ($, $$, prefersReducedMotion, SITE).
   ========================================================= */

/* One switch for all looping motion. Starting a demo switches motion back on. */
function setMotion(on) {
  document.body.classList.toggle("motion-off", !on);
  const btn = $("[data-motion]");
  if (!btn) return;
  /* the label names the action, so it replaces aria-pressed */
  btn.setAttribute("aria-label", on ? "Pause motion" : "Play motion");
  btn.title = btn.getAttribute("aria-label");
}
function initMotionToggle() {
  $("[data-motion]")?.addEventListener("click", () => setMotion(document.body.classList.contains("motion-off")));
}

/* Hero: the unit leans a little towards the pointer (mouse and trackpad only) */
function initParallax3d() {
  const hero = $("[data-parallax]");
  if (!hero || prefersReducedMotion || !window.matchMedia("(pointer: fine)").matches) return;
  const set = (x, y) => { hero.style.setProperty("--px", x.toFixed(3)); hero.style.setProperty("--py", y.toFixed(3)); };
  hero.addEventListener("pointermove", e => {
    if (document.body.classList.contains("motion-off")) return;
    const r = hero.getBoundingClientRect();
    set((e.clientX - r.left) / r.width - .5, (e.clientY - r.top) / r.height - .5);
  });
  hero.addEventListener("pointerleave", () => set(0, 0));
}

/* See inside: open and close the hot tap */
function initTap() {
  const flow = $("[data-flow]");
  if (!flow) return;
  const btn = $("[data-tap]", flow);
  const status = $("[data-tap-status]", flow);
  let touched = false;
  const set = open => {
    flow.classList.toggle("is-on", open);
    btn.setAttribute("aria-pressed", String(open));
    btn.textContent = open ? "Close the tap" : "Open the hot tap";
    status.textContent = open
      ? "Tap open. Water is heated as it passes over the burner."
      : "Tap closed. Burner off, no stored water being reheated.";
  };
  btn.addEventListener("click", () => {
    touched = true;
    const open = !flow.classList.contains("is-on");
    if (open) setMotion(true);
    set(open);
  });
  /* Show it working once when it scrolls into view, unless the visitor got there first or prefers less motion */
  if (prefersReducedMotion || !("IntersectionObserver" in window)) return;
  const io = new IntersectionObserver(([e]) => {
    if (!e.isIntersecting) return;
    io.disconnect();
    setTimeout(() => { if (!touched) set(true); }, 600);
  }, { threshold: 0.5 });
  io.observe(flow);
}

/* Draw lines once, when the block scrolls into view */
function initDraw() {
  const blocks = $$("[data-draw]");
  blocks.forEach(b => $$("svg :is(path, circle, rect)", b).forEach(s => s.setAttribute("pathLength", "1")));
  if (!("IntersectionObserver" in window)) { blocks.forEach(b => b.classList.add("is-drawn")); return; }
  const io = new IntersectionObserver(entries => entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add("is-drawn"); io.unobserve(e.target); }
  }), { threshold: 0.35 });
  blocks.forEach(b => io.observe(b));
}

/* Pause looping animation in sections that are off screen */
function initLive() {
  if (!("IntersectionObserver" in window)) return;
  const io = new IntersectionObserver(entries => entries.forEach(e => e.target.classList.toggle("is-away", !e.isIntersecting)));
  $$("[data-live]").forEach(el => io.observe(el));
}

/* Wavy dividers fill with water in step with the scroll position */
function initDividers() {
  const items = $$("[data-divider]");
  if (!items.length) return;
  if (prefersReducedMotion) { items.forEach(el => el.style.setProperty("--p", 1)); return; }
  let ticking = false;
  const update = () => {
    const vh = window.innerHeight;
    items.forEach(el => {
      const p = (vh - el.getBoundingClientRect().top) / (vh * 0.7);
      el.style.setProperty("--p", Math.max(0, Math.min(1, p)).toFixed(3));
    });
    ticking = false;
  };
  window.addEventListener("scroll", () => { if (!ticking) { ticking = true; requestAnimationFrame(update); } }, { passive: true });
  window.addEventListener("resize", update);
  update();
}

/* Map: pick a region */
function initRegions() {
  const buttons = $$("[data-region]");
  buttons.forEach(btn => btn.addEventListener("click", () => {
    buttons.forEach(b => b.setAttribute("aria-pressed", String(b === btn)));
    $$(".h2-map .pin").forEach(pin => pin.classList.toggle("is-on", pin.classList.contains(`pin--${btn.dataset.region}`)));
  }));
}

/* Calculator: a pipe under each fixture, flowing faster as more of them run */
function initPipes() {
  const root = $("[data-calc]");
  if (!root) return;
  const rows = $$(".fixture", root);
  rows.forEach(row => {
    const pipe = document.createElement("span");
    pipe.className = "fixture-pipe";
    pipe.setAttribute("aria-hidden", "true");
    row.appendChild(pipe);
  });
  const sync = () => rows.forEach(row => {
    const n = parseInt($("output", row).value || $("output", row).textContent, 10);
    row.classList.toggle("is-running", n > 0);
    if (n > 0) row.style.setProperty("--speed", `${(1.2 / n).toFixed(2)}s`);
  });
  root.addEventListener("click", sync);
  sync();
}

/* Comparison: run the showers and watch the stored hot water run down */
function initRace() {
  const race = $("[data-race]");
  if (!race) return;
  const run = $("[data-race-run]", race);
  const us = $("[data-race-us]", race);
  const them = $("[data-race-them]", race);
  const cold = $("[data-tank-cold]", race);
  const say = () => {
    const running = race.classList.contains("is-running");
    const empty = race.classList.contains("is-empty");
    const started = race.classList.contains("has-run");
    run.textContent = running ? "Stop the showers" : "Run the showers";
    us.textContent = running ? "Heating water as it flows" : "Waiting for a tap";
    them.textContent = empty ? "Stored hot water used up. Now reheating."
      : running ? "Stored hot water running down"
      : started ? "Paused partway down" : "Full of hot water";
  };
  run.addEventListener("click", () => {
    const start = !race.classList.contains("is-running");
    if (start) setMotion(true);
    race.classList.add("has-run");
    race.classList.toggle("is-running", start);
    say();
  });
  cold.addEventListener("animationend", () => { race.classList.add("is-empty"); say(); });
  $("[data-race-reset]", race).addEventListener("click", () => {
    race.classList.remove("has-run", "is-running", "is-empty");
    say();
  });
}

/* The contact form has no endpoint yet (see submitForm in main.js), so say that plainly
   on this page. TODO: remove once submitForm sends the request. */
function initFormNotice() {
  const done = $(".form-success");
  if (!done) return;
  $(".icon-tile", done).innerHTML = ICONS.mail;    /* a tick would read as sent */
  $("h3", done).textContent = "Not sent yet";
  $("p", done).innerHTML = `This preview form is not connected. Please email <a href="mailto:${SITE.email}">${SITE.email}</a>.`;
  const foot = $(".form-foot small");
  if (foot) foot.textContent = "Preview: this form does not send yet.";
}

document.addEventListener("DOMContentLoaded", () => {
  initMotionToggle();
  initParallax3d();
  initTap();
  initDraw();
  initLive();
  initDividers();
  initRegions();
  initPipes();
  initRace();
});
