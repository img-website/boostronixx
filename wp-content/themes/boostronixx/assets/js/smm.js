/* Social Media Marketing page: play the pictures only while they are on
   screen, run the reels player (videos load only when near),
   light the process steps as the visitor scrolls, and switch plans in the
   pricing table on phones. Loaded with defer on this template only. */
(function () {
  "use strict";

  var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  var hasIO = "IntersectionObserver" in window;
  var each = function (list, fn) {
    [].forEach.call(list, fn);
  };

  /* ---------- play / pause with the viewport ---------- */
  var blocks = document.querySelectorAll(".smm-hv, .smm-plat-grid, .smm-ch, .smm-fmt-grid, .smm-work-grid, .smm-imp-wrap, .smm-ind-grid, .smm-why-grid");
  if (reduce || !hasIO) {
    each(blocks, function (el) {
      el.classList.add("is-play");
    });
  } else {
    var io = new IntersectionObserver(
      function (es) {
        es.forEach(function (e) {
          // The challenge rows and the funnel bars animate in once.
          if (e.target.classList.contains("smm-ch") || e.target.classList.contains("smm-imp-wrap")) {
            if (e.isIntersecting) e.target.classList.add("is-play");
            return;
          }
          e.target.classList.toggle("is-play", e.isIntersecting);
        });
      },
      { rootMargin: "0px 0px -8% 0px" },
    );
    each(blocks, function (el) {
      io.observe(el);
    });
  }

  /* ---------- Reels: our own player ----------
     Videos load only when the reels come near. The reel most in view plays
     muted (like Instagram); tap to pause/play, the speaker turns sound on,
     the bar seeks. Only one reel plays at a time. A reel with no hosted file
     uses Instagram's embed, whose script also loads only when near. */
  (function () {
    var row = document.querySelector("[data-reels]");
    if (!row) return;
    var reels = [].slice.call(row.querySelectorAll("[data-reel]"));
    var embeds = row.querySelector(".instagram-media");
    var saveData = navigator.connection && navigator.connection.saveData;
    var auto = !reduce && !saveData;
    var chosen = null; // a reel the visitor started or paused by hand
    var ratio = new Map();
    var loaded = false;

    var vid = function (f) {
      return f.querySelector("video");
    };
    var load = function () {
      if (loaded) return;
      loaded = true;
      reels.forEach(function (f) {
        var v = vid(f);
        if (v && !v.src) {
          v.preload = "metadata";
          v.src = v.getAttribute("data-src");
        }
      });
      if (embeds) {
        var s = document.createElement("script");
        s.src = "https://www.instagram.com/embed.js";
        s.async = true;
        document.body.appendChild(s);
      }
    };
    var play = function (f) {
      reels.forEach(function (o) {
        if (o !== f) vid(o).pause();
      });
      load();
      var p = vid(f).play();
      if (p && p.catch) p.catch(function () {});
    };
    var pick = function () {
      if (!auto || (chosen && chosen.dataset.hand === "paused")) return;
      if (chosen && (ratio.get(chosen) || 0) > 0.5) return;
      var best = null;
      var bestScore = -1;
      var mid = window.innerWidth / 2;
      reels.forEach(function (f) {
        var r = ratio.get(f) || 0;
        if (r < 0.6) return;
        var b = f.getBoundingClientRect();
        var score = r * 10 - Math.abs(b.left + b.width / 2 - mid) / window.innerWidth;
        if (score > bestScore) {
          bestScore = score;
          best = f;
        }
      });
      reels.forEach(function (f) {
        if (f !== best && f !== chosen) vid(f).pause();
      });
      if (best && vid(best).paused) play(best);
    };

    reels.forEach(function (f) {
      var v = vid(f);
      var hit = f.querySelector(".rp-hit");
      var mute = f.querySelector(".rp-mute");
      var bar = f.querySelector(".rp-bar");
      var fill = bar && bar.querySelector("i");
      var label = hit.getAttribute("aria-label").replace(/^Play /, "");
      v.addEventListener("play", function () {
        f.classList.add("is-playing");
        hit.setAttribute("aria-label", "Pause " + label);
      });
      v.addEventListener("pause", function () {
        f.classList.remove("is-playing");
        hit.setAttribute("aria-label", "Play " + label);
      });
      v.addEventListener("timeupdate", function () {
        if (v.duration && fill) fill.style.setProperty("--p", (v.currentTime / v.duration).toFixed(4));
      });
      hit.addEventListener("click", function () {
        chosen = f;
        if (v.paused) {
          f.dataset.hand = "played";
          play(f);
        } else {
          f.dataset.hand = "paused";
          v.pause();
        }
      });
      mute.addEventListener("click", function () {
        var on = v.muted;
        reels.forEach(function (o) {
          vid(o).muted = true;
          o.classList.remove("is-sound");
          o.querySelector(".rp-mute").setAttribute("aria-pressed", "false");
        });
        v.muted = !on;
        f.classList.toggle("is-sound", on);
        mute.setAttribute("aria-pressed", on ? "true" : "false");
        if (on && v.paused) {
          chosen = f;
          f.dataset.hand = "played";
          play(f);
        }
      });
      bar.addEventListener("click", function (e) {
        var b = bar.getBoundingClientRect();
        if (!v.duration) return;
        v.currentTime = Math.max(0, Math.min(1, (e.clientX - b.left) / b.width)) * v.duration;
      });
    });

    if (!hasIO) {
      load();
      return;
    }
    new IntersectionObserver(
      function (es) {
        if (es[0].isIntersecting) load();
      },
      { rootMargin: "400px 0px" },
    ).observe(row);
    var seen = new IntersectionObserver(
      function (es) {
        es.forEach(function (e) {
          ratio.set(e.target, e.isIntersecting ? e.intersectionRatio : 0);
          if (!e.isIntersecting) {
            vid(e.target).pause();
            if (chosen === e.target) {
              chosen = null;
              delete e.target.dataset.hand;
            }
          }
        });
        pick();
      },
      { threshold: [0, 0.3, 0.6, 0.9, 1] },
    );
    reels.forEach(function (f) {
      seen.observe(f);
    });
  })();

  /* ---------- process: steps light up as the visitor scrolls ---------- */
  (function () {
    var wrap = document.querySelector(".smm-steps-wrap");
    if (!wrap) return;
    var track = wrap.querySelector(".smm-steps-track");
    var steps = wrap.querySelectorAll(".smm-step");
    var queued = false;
    var update = function () {
      queued = false;
      var vh = window.innerHeight || document.documentElement.clientHeight;
      var r = wrap.getBoundingClientRect();
      var p = reduce ? 1 : (vh * 0.75 - r.top) / Math.max(1, r.height * 0.85);
      p = Math.max(0, Math.min(1, p));
      if (track) track.style.setProperty("--p", p.toFixed(3));
      each(steps, function (s) {
        var b = s.getBoundingClientRect();
        s.classList.toggle("is-lit", reduce || b.top < vh * 0.72);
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
