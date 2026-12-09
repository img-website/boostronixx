/* Digital Marketing page: play the illustrations only while they are on
   screen, link the service tiles to the channel hub, and light the
   industry cards under the pointer. Loaded with defer on this template. */
(function () {
  "use strict";

  var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var hasIO = "IntersectionObserver" in window;

  function svgs(el) {
    return el.tagName && el.tagName.toLowerCase() === "svg" ? [el] : el.querySelectorAll("svg");
  }

  /* SMIL (the moving dots in the funnel and the hub) can't be paused from
     CSS, so pause / resume each SVG with the block. */
  function play(el, on) {
    el.classList.toggle("is-play", on);
    [].forEach.call(svgs(el), function (s) {
      if (!s.pauseAnimations) return;
      if (on) s.unpauseAnimations();
      else s.pauseAnimations();
    });
  }

  var blocks = document.querySelectorAll(".dm-fn, .dm-hub, .dm-scr, .dm-track, .dm-rep, .dm-90s, .dm-90-bar, .dm-ind-grid");

  if (reduce) {
    [].forEach.call(document.querySelectorAll(".dm-page animateMotion, .dm-page animate"), function (a) {
      a.parentNode.removeChild(a);
    });
  } else if (!hasIO) {
    [].forEach.call(blocks, function (el) {
      play(el, true);
    });
  } else {
    var io = new IntersectionObserver(
      function (es) {
        es.forEach(function (e) {
          play(e.target, e.isIntersecting);
        });
      },
      { rootMargin: "80px 0px" },
    );
    [].forEach.call(blocks, function (el) {
      play(el, false);
      io.observe(el);
    });
  }

  /* ---------- service tiles <-> channel hub ---------- */
  var hub = document.querySelector(".dm-hub");
  var tiles = document.querySelectorAll(".dm-tile[data-ch]");
  if (hub && tiles.length) {
    var parts = hub.querySelectorAll("[data-ch]");
    var keys = [].map.call(tiles, function (t) {
      return t.getAttribute("data-ch");
    });
    var hover = false;
    var idx = -1;
    var timer = 0;

    var focus = function (key, withTile) {
      hub.classList.toggle("is-focus", !!key);
      [].forEach.call(parts, function (p) {
        p.classList.toggle("is-on", !!key && p.getAttribute("data-ch") === key);
      });
      [].forEach.call(tiles, function (t) {
        t.classList.toggle("is-on", !!withTile && t.getAttribute("data-ch") === key);
      });
    };

    /* A slow tour round the hub while nobody is pointing at a tile. */
    var tour = function () {
      clearTimeout(timer);
      if (reduce) return;
      timer = setTimeout(function step() {
        if (!hover && hub.classList.contains("is-play") && !document.hidden) {
          idx = (idx + 1) % keys.length;
          focus(keys[idx], false);
        }
        timer = setTimeout(step, 2400);
      }, 1400);
    };

    [].forEach.call(tiles, function (t) {
      var key = t.getAttribute("data-ch");
      var on = function () {
        hover = true;
        idx = keys.indexOf(key);
        focus(key, true);
      };
      var off = function () {
        hover = false;
        focus(null, false);
        tour();
      };
      t.addEventListener("mouseenter", on);
      t.addEventListener("mouseleave", off);
      t.addEventListener("focusin", on);
      t.addEventListener("focusout", off);
    });
    tour();
  }

  /* ---------- first 90 days: the progress bar follows the scroll ---------- */
  (function () {
    var bar = document.querySelector(".dm-90-bar");
    var sec = bar && bar.closest("section");
    if (!sec) return;
    var day = bar.querySelector(".dm-90-now b");
    var queued = false;
    var update = function () {
      queued = false;
      var r = sec.getBoundingClientRect();
      var p = (window.innerHeight * 0.75 - r.top) / (r.height * 0.8);
      p = Math.max(0, Math.min(1, p));
      bar.style.setProperty("--p", p.toFixed(3));
      if (day) day.textContent = String(Math.round(p * 90));
    };
    window.addEventListener(
      "scroll",
      function () {
        if (!queued) {
          queued = true;
          window.requestAnimationFrame(update);
        }
      },
      { passive: true },
    );
    update();
  })();

  /* ---------- industry cards: glow follows the pointer ---------- */
  [].forEach.call(document.querySelectorAll(".dm-icard"), function (card) {
    card.addEventListener("pointermove", function (e) {
      if (e.pointerType === "touch") return;
      var r = card.getBoundingClientRect();
      card.style.setProperty("--mx", e.clientX - r.left + "px");
      card.style.setProperty("--my", e.clientY - r.top + "px");
    });
  });

  /* ---------- Pricing table: plan switcher on phones ---------- */
  [].forEach.call(document.querySelectorAll(".dm-pt-switch"), function (sw) {
    var table = sw.nextElementSibling;
    if (!table || !table.classList.contains("dm-pt")) return;
    var btns = sw.querySelectorAll(".dm-pt-sw");
    [].forEach.call(btns, function (b) {
      b.addEventListener("click", function () {
        [].forEach.call(btns, function (o) { o.setAttribute("aria-pressed", o === b ? "true" : "false"); });
        table.setAttribute("data-sel", b.getAttribute("data-p"));
      });
    });
  });
})();
