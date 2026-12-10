/*
 * Portfolio hero deck (page-portfolio.php, styles in assets/css/portfolio.css).
 * Rotates the front browser window through the client homepages, updates the
 * caption link and progress bars, pauses on hover/focus or when the tab is
 * hidden, and lets the progress buttons jump to a project. Without JS the
 * first project simply stays in front.
 */
(function () {
  var deck = document.querySelector("[data-pfh-deck]");
  if (!deck) return;
  var stage = deck.querySelector(".pfh-stage");
  var wins = [].slice.call(deck.querySelectorAll(".pfh-win"));
  var bars = [].slice.call(deck.querySelectorAll(".pfh-prog button"));
  var cat = deck.querySelector("[data-pfh-cat]");
  var name = deck.querySelector("[data-pfh-name]");
  var place = deck.querySelector("[data-pfh-place]");
  var link = deck.querySelector("[data-pfh-link]");
  var n = wins.length;
  var ms = 4600;
  var active = 0;
  var timer = 0;
  var paused = false;
  var reduce = window.matchMedia && window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  if (n < 2) return;
  deck.style.setProperty("--pfh-ms", ms + "ms");

  function caption(w) {
    cat.textContent = w.getAttribute("data-cat");
    name.textContent = w.getAttribute("data-name");
    place.textContent = " · " + w.getAttribute("data-place");
    link.setAttribute("href", w.getAttribute("data-url"));
    link.setAttribute("aria-label", "View case study: " + w.getAttribute("data-name"));
  }

  function progress() {
    bars.forEach(function (b, i) {
      b.classList.remove("is-on", "is-done");
      b.setAttribute("aria-current", i === active ? "true" : "false");
      if (i < active) b.classList.add("is-done");
    });
    var on = bars[active];
    if (on) {
      void on.offsetWidth; // restart the fill animation
      on.classList.add("is-on");
    }
  }

  function go(next) {
    var prev = active;
    if (next === prev) return;
    active = next;
    wins.forEach(function (w, i) {
      var pos = (i - active + n) % n;
      w.setAttribute("aria-hidden", pos === 0 ? "false" : "true");
      if (i === prev && !reduce) {
        w.classList.add("is-out");
        setTimeout(function () {
          w.classList.add("no-tr");
          w.classList.remove("is-out");
          w.setAttribute("data-pos", String((i - active + n) % n));
          void w.offsetWidth;
          w.classList.remove("no-tr");
        }, 620);
      } else {
        w.setAttribute("data-pos", String(pos));
      }
    });
    caption(wins[active]);
    progress();
    schedule();
  }

  function schedule() {
    clearTimeout(timer);
    if (reduce || paused) return;
    timer = setTimeout(function () {
      go((active + 1) % n);
    }, ms);
  }

  function pause(on) {
    paused = on;
    deck.classList.toggle("is-paused", on);
    if (on) {
      clearTimeout(timer);
    } else {
      progress();
      schedule();
    }
  }

  bars.forEach(function (b, i) {
    b.addEventListener("click", function () {
      go(i);
    });
  });
  deck.addEventListener("mouseenter", function () { pause(true); });
  deck.addEventListener("mouseleave", function () { pause(false); });
  deck.addEventListener("focusin", function () { pause(true); });
  deck.addEventListener("focusout", function (e) {
    if (!deck.contains(e.relatedTarget)) pause(false);
  });
  document.addEventListener("visibilitychange", function () {
    if (document.hidden) {
      clearTimeout(timer);
    } else if (!paused) {
      progress();
      schedule();
    }
  });

  if (!reduce) stage.classList.add("is-dealt");
  progress();
  schedule();
})();
