/* SEO Services page: play the pictures only while they are on screen, fill
   the process track as the visitor scrolls, and switch plans in the pricing
   table on phones. Loaded with defer on this template only. */
(function () {
  "use strict";

  var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var each = function (list, fn) {
    [].forEach.call(list, fn);
  };

  /* ---------- play / pause with the viewport ---------- */
  var blocks = document.querySelectorAll(".seo-hv, .seo-car, .seo-steps, .seo-cs, .seo-gantt, .seo-tls, .seo-ind-grid, .seo-why-grid");
  if (reduce || !("IntersectionObserver" in window)) {
    each(blocks, function (el) {
      el.classList.add("is-play");
    });
  } else {
    var io = new IntersectionObserver(
      function (es) {
        es.forEach(function (e) {
          e.target.classList.toggle("is-play", e.isIntersecting);
        });
      },
      { rootMargin: "0px 0px -8% 0px" },
    );
    each(blocks, function (el) {
      io.observe(el);
    });
  }

  /* ---------- process: the track fills and the steps light up ---------- */
  (function () {
    var wrap = document.querySelector(".seo-steps-wrap");
    if (!wrap) return;
    var track = wrap.querySelector(".seo-steps-track");
    var steps = wrap.querySelectorAll(".seo-step");
    var n = steps.length;
    var queued = false;
    var update = function () {
      queued = false;
      var r = wrap.getBoundingClientRect();
      var vh = window.innerHeight || document.documentElement.clientHeight;
      var p = reduce ? 1 : (vh * 0.72 - r.top) / Math.max(1, r.height * 0.85);
      p = Math.max(0, Math.min(1, p));
      if (track) track.style.setProperty("--p", p.toFixed(3));
      each(steps, function (s, i) {
        s.classList.toggle("is-lit", n < 2 ? p > 0 : p >= i / (n - 1) - 0.02);
      });
    };
    var onScroll = function () {
      if (!queued) {
        queued = true;
        window.requestAnimationFrame(update);
      }
    };
    window.addEventListener("scroll", onScroll, { passive: true });
    window.addEventListener("resize", onScroll);
    update();
  })();

  /* ---------- What's included: tabs carousel ----------
     Auto-advances every 9s while on screen (paused on hover / focus, never
     with reduced motion), stops for good once the visitor picks a slide. */
  (function () {
    var car = document.querySelector("[data-seo-car]");
    if (!car) return;
    var tabs = [].slice.call(car.querySelectorAll('[role="tab"]'));
    var panels = [].slice.call(car.querySelectorAll('[role="tabpanel"]'));
    if (tabs.length < 2) return;
    var DUR = 9000;
    var cur = 0;
    var timer = 0;
    var auto = !reduce;
    var hold = false;
    var seen = false;
    car.style.setProperty("--dur", DUR / 1000 + "s");
    car.classList.add("is-ready");

    var run = function () {
      clearTimeout(timer);
      tabs.forEach(function (t) {
        t.classList.remove("is-run");
      });
      if (!auto || !seen) return;
      var t = tabs[cur];
      void t.offsetWidth; // restart the progress bar
      t.classList.add("is-run");
      var left = DUR;
      var start = Date.now();
      var tick = function () {
        if (hold) {
          start = Date.now();
          timer = setTimeout(tick, 200);
          return;
        }
        left -= Date.now() - start;
        start = Date.now();
        if (left <= 0) show(cur + 1);
        else timer = setTimeout(tick, Math.min(left, 200));
      };
      timer = setTimeout(tick, 200);
    };

    var show = function (i, focus) {
      cur = (i + tabs.length) % tabs.length;
      tabs.forEach(function (t, k) {
        var on = k === cur;
        t.setAttribute("aria-selected", on ? "true" : "false");
        t.tabIndex = on ? 0 : -1;
      });
      panels.forEach(function (p, k) {
        var on = k === cur;
        p.classList.toggle("is-on", on);
        p.hidden = !on;
      });
      if (focus) tabs[cur].focus();
      var strip = tabs[cur].parentNode;
      if (strip.scrollWidth > strip.clientWidth) {
        strip.scrollTo({ left: tabs[cur].offsetLeft - 16, behavior: reduce ? "auto" : "smooth" });
      }
      run();
    };
    var pick = function (i, focus) {
      auto = false;
      show(i, focus);
    };

    tabs.forEach(function (t, k) {
      t.addEventListener("click", function () {
        pick(k);
      });
      t.addEventListener("keydown", function (e) {
        var to = { ArrowRight: k + 1, ArrowLeft: k - 1, Home: 0, End: tabs.length - 1 }[e.key];
        if (to === undefined) return;
        e.preventDefault();
        pick(to, true);
      });
    });
    var prev = car.querySelector(".seo-car-prev");
    var next = car.querySelector(".seo-car-next");
    if (prev) prev.addEventListener("click", function () { pick(cur - 1); });
    if (next) next.addEventListener("click", function () { pick(cur + 1); });

    car.addEventListener("mouseenter", function () { hold = true; });
    car.addEventListener("mouseleave", function () { hold = false; });
    car.addEventListener("focusin", function () { hold = true; });
    car.addEventListener("focusout", function () { hold = false; });

    /* Swipe between slides on touch screens. */
    var x0 = null;
    var stage = car.querySelector(".seo-car-stage");
    stage.addEventListener("touchstart", function (e) { x0 = e.touches[0].clientX; }, { passive: true });
    stage.addEventListener("touchend", function (e) {
      if (x0 === null) return;
      var dx = e.changedTouches[0].clientX - x0;
      x0 = null;
      if (Math.abs(dx) > 45) pick(cur + (dx < 0 ? 1 : -1));
    }, { passive: true });

    /* Start the clock only once the carousel is on screen. */
    if ("IntersectionObserver" in window) {
      new IntersectionObserver(function (es) {
        seen = es[0].isIntersecting;
        if (seen) run();
        else clearTimeout(timer);
      }, { threshold: 0.35 }).observe(car);
    } else {
      seen = true;
    }
    show(0);
  })();

  /* ---------- pricing table: plan switcher on phones ---------- */
  each(document.querySelectorAll(".dm-pt-switch"), function (sw) {
    var table = sw.nextElementSibling;
    if (!table || !table.classList.contains("dm-pt")) return;
    var btns = sw.querySelectorAll(".dm-pt-sw");
    each(btns, function (b) {
      b.addEventListener("click", function () {
        each(btns, function (o) {
          o.setAttribute("aria-pressed", o === b ? "true" : "false");
        });
        table.setAttribute("data-sel", b.getAttribute("data-p"));
      });
    });
  });
})();
