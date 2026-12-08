/* BoostronixX home page (v2) — interactive mock-ups. Loaded on the front page only. */
(function () {
  "use strict";
  var $ = function (id) {
    return document.getElementById(id);
  };
  var reduce =
    window.matchMedia &&
    window.matchMedia("(prefers-reduced-motion: reduce)").matches;
  function sleep(ms) {
    return new Promise(function (r) {
      setTimeout(r, ms);
    });
  }

  /* ---------- motion starts on the visitor's first scroll, tap, key or pointer move ----------
     The page paints complete and still; the mock-up loops, word rotator and counters begin
     once someone engages. Keeps the first paint steady and the main thread free while loading.
     html.bx-go releases the CSS loops held in home.css. */
  var onEngage = (window.bxOnEngage =
    window.bxOnEngage ||
    (function () {
      var done = false,
        queue = [],
        evs = ["pointerdown", "pointermove", "touchstart", "keydown", "wheel", "scroll"];
      function go() {
        if (done) return;
        done = true;
        evs.forEach(function (e) {
          window.removeEventListener(e, go, true);
        });
        document.documentElement.classList.add("bx-go");
        queue.splice(0).forEach(function (f) {
          try {
            f();
          } catch (err) {}
        });
      }
      evs.forEach(function (e) {
        window.addEventListener(e, go, { capture: true, passive: true });
      });
      return function (f) {
        done ? f() : queue.push(f);
      };
    })());

  function onView(el, fn, threshold) {
    if (!el) return;
    onEngage(function () {
      if (!("IntersectionObserver" in window)) return fn();
      var io = new IntersectionObserver(
        function (es) {
          if (es[0].isIntersecting) {
            io.disconnect();
            fn();
          }
        },
        { threshold: threshold || 0.2 },
      );
      io.observe(el);
    });
  }
  window.hxOnView = onView;

  /* Below-the-fold modules set up in their own idle tasks after the first paint,
     so no single start-up task holds the main thread for long. */
  function later(fn) {
    var run = function () {
      try {
        fn();
      } catch (err) {}
    };
    if ("requestIdleCallback" in window) requestIdleCallback(run, { timeout: 2500 });
    else setTimeout(run, 200);
  }

  /* Below-the-fold widgets set themselves up once their section comes within half a screen
     of the viewport. Nothing measures or rebuilds sections a visitor has not reached, and
     those sections stay unrendered until then (content-visibility in home.css). */
  function near(el, fn) {
    var box = el && el.closest ? el.closest("section") || el : el;
    if (!box || !("IntersectionObserver" in window)) return later(fn);
    var io = new IntersectionObserver(
      function (es) {
        for (var i = 0; i < es.length; i++) {
          if (es[i].isIntersecting) {
            io.disconnect();
            try {
              fn();
            } catch (err) {}
            return;
          }
        }
      },
      { rootMargin: "50% 0px 50% 0px" },
    );
    io.observe(box);
  }

  /* ---------- floating WhatsApp: visible once the hero is out of view ---------- */
  (function () {
    var wa = $("hxWaFloat"),
      hero = $("hero");
    if (!wa || !hero || !("IntersectionObserver" in window)) return;
    new IntersectionObserver(
      function (es) {
        var inView = es[0].isIntersecting;
        wa.classList.toggle("is-on", !inView);
        wa.tabIndex = inView ? -1 : 0;
        wa.setAttribute("aria-hidden", inView ? "true" : "false");
      },
      { threshold: 0 },
    ).observe(hero);
  })();

  /* ---------- play CSS story loops only while visible ---------- */
  (function () {
    var els = document.querySelectorAll(".hx-sc, .hx-play");
    if (!els.length) return;
    if (!("IntersectionObserver" in window)) {
      [].forEach.call(els, function (el) {
        el.classList.add("is-play");
      });
      return;
    }
    onEngage(function () {
      var io = new IntersectionObserver(
        function (es) {
          es.forEach(function (e) {
            e.target.classList.toggle("is-play", e.isIntersecting);
          });
        },
        { threshold: 0.15 },
      );
      [].forEach.call(els, function (el) {
        io.observe(el);
      });
    });
  })();

  /* ---------- swipeable, likeable post media (Instagram / Facebook style) ---------- */
  // media: element that receives gestures; track: flex row of slides.
  // opts.onChange(index), opts.onLike(fromDoubleTap)
  function hxCarousel(media, track, opts) {
    var n = track.children.length,
      idx = 0,
      startX = 0,
      dx = 0,
      down = false,
      dragging = false,
      lastTap = 0,
      lastUser = 0;
    function go(i, user) {
      idx = (i + n) % n;
      track.style.transform = "translateX(" + -100 * idx + "%)";
      if (user) lastUser = Date.now();
      if (opts.onChange) opts.onChange(idx);
    }
    media.addEventListener("pointerdown", function (e) {
      down = true;
      dragging = false;
      startX = e.clientX;
      dx = 0;
      try {
        media.setPointerCapture(e.pointerId);
      } catch (err) {}
    });
    media.addEventListener("pointermove", function (e) {
      if (!down) return;
      dx = e.clientX - startX;
      if (Math.abs(dx) > 6) {
        dragging = true;
        media.classList.add("dragging");
        var w = media.clientWidth || 1;
        track.style.transform =
          "translateX(calc(" + -100 * idx + "% + " + dx + "px))";
        if (Math.abs(dx) > w) dx = dx > 0 ? w : -w;
      }
    });
    function up() {
      if (!down) return;
      down = false;
      media.classList.remove("dragging");
      if (dragging) {
        if (dx < -40) go(idx + 1, true);
        else if (dx > 40) go(idx - 1, true);
        else go(idx, true);
        return;
      }
      var now = Date.now();
      if (now - lastTap < 320) {
        lastTap = 0;
        lastUser = now;
        if (opts.onLike) opts.onLike(true);
      } else {
        lastTap = now;
      }
    }
    media.addEventListener("pointerup", up);
    media.addEventListener("pointercancel", up);
    return {
      go: go,
      next: function () {
        go(idx + 1, false);
      },
      index: function () {
        return idx;
      },
      idleFor: function () {
        return Date.now() - lastUser;
      },
      size: n,
    };
  }
  window.hxCarousel = hxCarousel;

  function burstAt(burst) {
    if (!burst) return;
    burst.classList.remove("go");
    void burst.offsetWidth;
    burst.classList.add("go");
  }

  /* ---------- GA4 mock: hover tooltip + realtime card ---------- */
  near($("hxGa"), function () {
    var ga = $("hxGa");
    if (!ga) return;
    var chart = ga.querySelector(".hx-ga-chart"),
      vline = $("hxGaV"),
      pt = $("hxGaPt"),
      tip = $("hxGaTip"),
      xs = [0, 57, 114, 171, 229, 286, 343, 400],
      ys = [104, 98, 96, 82, 74, 56, 44, 24],
      py = [118, 116, 112, 110, 104, 100, 96, 92],
      days = ["Jun 1", "Jun 5", "Jun 9", "Jun 13", "Jun 17", "Jun 21", "Jun 25", "Jun 28"],
      cur = 7,
      userT = 0;
    function val(y) {
      return Math.round(((140 - y) / 132) * 60000 * 0.8 + 1200);
    }
    function show(i) {
      cur = i;
      var l = (xs[i] / 400) * 100 + "%",
        t = (ys[i] / 140) * 100 + "%";
      vline.style.left = l;
      pt.style.left = l;
      pt.style.top = t;
      tip.style.left = "clamp(70px, " + l + ", calc(100% - 70px))";
      tip.style.top = t;
      $("hxGaTipD").textContent = days[i];
      $("hxGaTipV").textContent = val(ys[i]).toLocaleString("en-IN");
      $("hxGaTipP").textContent = val(py[i]).toLocaleString("en-IN");
      ga.classList.add("is-hover");
    }
    chart.addEventListener("pointermove", function (e) {
      var r = chart.getBoundingClientRect(),
        x = ((e.clientX - r.left) / r.width) * 400,
        best = 0;
      xs.forEach(function (v, k) {
        if (Math.abs(v - x) < Math.abs(xs[best] - x)) best = k;
      });
      userT = Date.now();
      show(best);
    });
    var bars = $("hxGaBars"),
      rt = $("hxGaRt"),
      hs = [];
    for (var k = 0; k < 28; k++) {
      var b = document.createElement("i");
      hs.push(20 + Math.random() * 80);
      b.style.height = hs[k] + "%";
      bars.appendChild(b);
    }
    var n = 37;
    function tick() {
      hs.shift();
      hs.push(18 + Math.random() * 82);
      [].forEach.call(bars.children, function (b, k) {
        b.style.height = hs[k] + "%";
      });
      n = Math.max(24, Math.min(52, n + Math.round(Math.random() * 6 - 3)));
      rt.textContent = n;
      if (Date.now() - userT > 4000) show((cur + 1) % xs.length);
    }
    if (reduce) {
      show(7);
      return;
    }
    onView(ga, function () {
      show(7);
      setInterval(function () {
        if (ga.classList.contains("is-play")) tick();
      }, 1600);
    });
  });

  /* ---------- social phone: Instagram <-> Facebook flip every 5 s ---------- */
  near($("hxFlip"), function () {
    var f = $("hxFlip");
    if (!f) return;
    var ig = f.querySelector(".hx-face-ig"),
      fb = f.querySelector(".hx-face-fb"),
      tags = f.querySelectorAll(".hx-flip-tag button");
    function setup(face, isFb) {
      var media = face.querySelector(".hx-media"),
        track = face.querySelector(".hx-track"),
        burst = face.querySelector(".hx-burst"),
        count = face.querySelector(".hx-count"),
        dots = face.querySelectorAll(".hx-dots-ig i"),
        like = face.querySelector(".hx-like"),
        btn = face.querySelector(isFb ? ".hx-fblike" : ".hx-like-btn");
      function setLiked(on) {
        if (isFb) {
          face.classList.toggle("is-liked", on);
        } else if (like) {
          like.classList.remove("liked");
          void like.offsetWidth;
          if (on) like.classList.add("liked");
        }
      }
      var c = hxCarousel(media, track, {
        onChange: function (n) {
          if (count) count.textContent = n + 1 + "/" + track.children.length;
          [].forEach.call(dots, function (d, k) {
            d.className = k === n ? "on" : "";
          });
          setLiked(false);
        },
        onLike: function () {
          burstAt(burst);
          setLiked(true);
        },
      });
      if (btn) {
        btn.addEventListener("click", function () {
          setLiked(isFb ? !face.classList.contains("is-liked") : !like.classList.contains("liked"));
        });
      }
      c.like = function () {
        burstAt(burst);
        setLiked(true);
      };
      return c;
    }
    var cIg = setup(ig, false),
      cFb = setup(fb, true),
      onFb = false,
      lastFlip = Date.now(),
      pickedAt = 0;
    function flip() {
      onFb = !onFb;
      f.classList.add("is-anim");
      f.classList.toggle("is-fb", onFb);
      [].forEach.call(tags, function (t, k) {
        var on = k === (onFb ? 1 : 0);
        t.classList.toggle("on", on);
        t.setAttribute("aria-selected", on ? "true" : "false");
      });
      lastFlip = Date.now();
      setTimeout(function () {
        f.classList.remove("is-anim");
      }, 1200);
    }
    // The Instagram / Facebook switch under the phone: click to flip; the
    // auto-flip waits 9 s after a pick so the chosen post stays put.
    [].forEach.call(tags, function (t, k) {
      t.addEventListener("click", function () {
        pickedAt = Date.now();
        if ((k === 1) !== onFb) flip();
      });
    });
    if (reduce) return;
    onView(f, function () {
      var step = 0;
      setInterval(function () {
        if (!f.classList.contains("is-play")) return;
        var c = onFb ? cFb : cIg;
        if (c.idleFor() < 4000 || Date.now() - pickedAt < 9000) return;
        step++;
        if (Date.now() - lastFlip >= 5000) {
          flip();
          step = 0;
        } else if (step === 1) {
          c.like();
        } else if (step === 2) {
          c.next();
        }
      }, 1250);
    });
  });

  /* ---------- proportional scaling: [data-fitw] keeps its desktop layout and shrinks with its column ---------- */
  (function () {
    var els = [].slice.call(document.querySelectorAll("[data-fitw]"));
    if (!els.length) return;
    // Each element joins `live` when its section comes near; resizes only touch those.
    var live = [],
      ro = "ResizeObserver" in window ? new ResizeObserver(all) : null;
    function apply(el) {
      var p = el.parentNode,
        w = Number(el.getAttribute("data-fitw")),
        avail = p.clientWidth;
      if (!avail) return;
      if (avail >= w - 0.5) {
        if (el.classList.contains("is-fit")) {
          el.classList.remove("is-fit");
          el.style.width = "";
          el.style.transform = "";
          p.style.height = "";
        }
        return;
      }
      var k = avail / w;
      el.classList.add("is-fit");
      el.style.width = w + "px";
      el.style.transform = "scale(" + k.toFixed(4) + ")";
      p.style.height = Math.ceil(el.offsetHeight * k) + "px";
    }
    var queued = false;
    function all() {
      if (queued) return;
      queued = true;
      requestAnimationFrame(function () {
        queued = false;
        live.forEach(apply);
      });
    }
    window.addEventListener("resize", all);
    window.addEventListener("load", all);
    els.forEach(function (el) {
      near(el, function () {
        live.push(el);
        apply(el);
        if (ro) ro.observe(el);
      });
    });
  })();

  /* ---------- scale fixed-size desktop views ([data-fit] = design width) to their frame ---------- */
  (function () {
    var els = [].slice.call(document.querySelectorAll("[data-fit]"));
    if (!els.length) return;
    var live = [],
      ro = "ResizeObserver" in window ? new ResizeObserver(fit) : null;
    function fitOne(el) {
      var w = el.parentNode.clientWidth;
      if (w) el.style.setProperty("--fit", (w / Number(el.getAttribute("data-fit"))).toFixed(4));
    }
    function fit() {
      live.forEach(fitOne);
    }
    window.addEventListener("resize", fit);
    els.forEach(function (el) {
      near(el, function () {
        live.push(el);
        fitOne(el);
        if (ro) ro.observe(el.parentNode);
      });
    });
  })();

  /* ---------- dust transition: a layer crumbles into particles, the next one assembles ---------- */
  (function () {
    var stages = document.querySelectorAll("[data-dust]");
    if (!stages.length) return;
    var ns = "http://www.w3.org/2000/svg",
      defs = null,
      fid = 0;
    function makeFilter() {
      if (!defs) {
        defs = document.createElementNS(ns, "svg");
        defs.setAttribute("width", "0");
        defs.setAttribute("height", "0");
        defs.setAttribute("aria-hidden", "true");
        defs.style.position = "absolute";
        document.body.appendChild(defs);
      }
      var id = "hxDustF" + ++fid,
        f = document.createElementNS(ns, "filter"),
        t = document.createElementNS(ns, "feTurbulence"),
        d = document.createElementNS(ns, "feDisplacementMap");
      f.setAttribute("id", id);
      ["x", "y"].forEach(function (k) {
        f.setAttribute(k, "-25%");
      });
      f.setAttribute("width", "150%");
      f.setAttribute("height", "150%");
      t.setAttribute("type", "fractalNoise");
      t.setAttribute("baseFrequency", "0.85");
      t.setAttribute("numOctaves", "2");
      t.setAttribute("seed", String(fid * 7));
      t.setAttribute("result", "n");
      d.setAttribute("in", "SourceGraphic");
      d.setAttribute("in2", "n");
      d.setAttribute("scale", "0");
      d.setAttribute("xChannelSelector", "R");
      d.setAttribute("yChannelSelector", "G");
      f.appendChild(t);
      f.appendChild(d);
      defs.appendChild(f);
      return { id: id, disp: d };
    }
    function ease(t) {
      return t < 0.5 ? 2 * t * t : 1 - Math.pow(-2 * t + 2, 2) / 2;
    }
    function run(stage) {
      var layers = [].slice.call(stage.querySelectorAll(".hx-dl")),
        canvas = stage.querySelector(".hx-dust-c"),
        ctx = canvas.getContext("2d"),
        holds = (stage.getAttribute("data-hold") || "3000").split(",").map(Number),
        filt = makeFilter(),
        parts = [],
        cur = 0,
        dpr = Math.min(window.devicePixelRatio || 1, 2),
        W = 0,
        H = 0;
      function size() {
        W = stage.clientWidth;
        H = stage.clientHeight;
        canvas.width = W * dpr;
        canvas.height = H * dpr;
        canvas.style.width = W + "px";
        canvas.style.height = H + "px";
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
      }
      size();
      window.addEventListener("resize", size);
      function palette(el) {
        return (el.getAttribute("data-palette") || "#888").split(",");
      }
      function mask(el, css) {
        el.style.webkitMaskImage = css;
        el.style.maskImage = css;
      }
      function clear(el) {
        mask(el, "");
        el.style.filter = "";
        el.style.opacity = "";
      }
      function tween(ms, step) {
        return new Promise(function (res) {
          var t0 = performance.now();
          function f(now) {
            var t = Math.min(1, (now - t0) / ms);
            step(t);
            draw();
            if (t < 1) requestAnimationFrame(f);
            else res();
          }
          requestAnimationFrame(f);
        });
      }
      function draw() {
        ctx.clearRect(0, 0, W, H);
        for (var i = parts.length - 1; i >= 0; i--) {
          var p = parts[i];
          if (p.tx !== undefined) {
            p.k = Math.min(1, p.k + p.sp);
            var e = ease(p.k);
            p.x = p.sx + (p.tx - p.sx) * e;
            p.y = p.sy + (p.ty - p.sy) * e;
            p.a = p.k < 0.85 ? 0.95 : (1 - p.k) * 6;
            if (p.k >= 1) {
              parts.splice(i, 1);
              continue;
            }
          } else {
            p.x += p.vx;
            p.y += p.vy;
            p.vx *= 0.985;
            p.vy -= 0.012;
            p.a -= p.fade;
            if (p.a <= 0) {
              parts.splice(i, 1);
              continue;
            }
          }
          ctx.globalAlpha = Math.max(0, p.a);
          ctx.fillStyle = p.c;
          ctx.fillRect(p.x, p.y, p.s, p.s);
        }
        ctx.globalAlpha = 1;
      }
      function crumble(el) {
        var pal = palette(el);
        el.style.filter = "url(#" + filt.id + ")";
        return tween(1000, function (t) {
          var pct = -20 + t * 140;
          mask(el, "linear-gradient(100deg, transparent " + (pct - 16) + "%, #000 " + (pct + 6) + "%)");
          filt.disp.setAttribute("scale", String(10 + t * 70));
          for (var k = 0; k < 26; k++) {
            parts.push({
              x: (W * (pct + Math.random() * 10)) / 100,
              y: Math.random() * H,
              vx: 0.8 + Math.random() * 2.6,
              vy: -0.6 - Math.random() * 1.6,
              s: 1 + Math.random() * 2.4,
              a: 0.9,
              fade: 0.012 + Math.random() * 0.02,
              c: pal[(Math.random() * pal.length) | 0],
            });
          }
        }).then(function () {
          el.classList.remove("is-on");
          clear(el);
        });
      }
      function assemble(el) {
        var pal = palette(el);
        el.classList.add("is-on");
        el.style.filter = "url(#" + filt.id + ")";
        mask(el, "linear-gradient(100deg, #000 -20%, transparent 0%)");
        for (var k = 0; k < 420; k++) {
          var tx = Math.random() * W,
            ty = Math.random() * H;
          parts.push({
            sx: tx - 80 - Math.random() * 220,
            sy: ty + (Math.random() - 0.5) * 260,
            tx: tx,
            ty: ty,
            k: -(tx / W) * 0.9,
            sp: 0.022 + Math.random() * 0.014,
            s: 1 + Math.random() * 2.2,
            a: 0,
            c: pal[(Math.random() * pal.length) | 0],
          });
        }
        return tween(1150, function (t) {
          var pct = -20 + t * 140;
          mask(el, "linear-gradient(100deg, #000 " + (pct - 8) + "%, transparent " + (pct + 14) + "%)");
          filt.disp.setAttribute("scale", String(80 * (1 - t)));
        }).then(function () {
          clear(el);
        });
      }
      async function loop() {
        while (true) {
          await sleep(holds[cur % holds.length] || holds[0]);
          while (!stage.classList.contains("is-play") || document.hidden) await sleep(400);
          var next = (cur + 1) % layers.length;
          await crumble(layers[cur]);
          await assemble(layers[next]);
          await tween(900, function () {});
          parts.length = 0;
          ctx.clearRect(0, 0, W, H);
          cur = next;
        }
      }
      onView(stage, loop);
    }
    if (reduce) return;
    [].forEach.call(stages, function (stage) {
      near(stage, function () {
        run(stage);
      });
    });
  })();

  /* ---------- UI/UX canvas: your own cursor joins the collaborators ---------- */
  near($("hxFigma"), function () {
    var fg = $("hxFigma"),
      me = $("hxFgMe");
    if (!fg || !me) return;
    var canvas = fg.querySelector(".hx-fg-canvas");
    canvas.addEventListener("pointermove", function (e) {
      if (e.pointerType === "touch") return;
      var r = canvas.getBoundingClientRect();
      me.style.transform = "translate(" + (e.clientX - r.left) + "px," + (e.clientY - r.top) + "px)";
      fg.classList.add("is-me");
    });
    canvas.addEventListener("pointerleave", function () {
      fg.classList.remove("is-me");
    });
  });

  /* reduced motion: park the road vehicles; otherwise hold them until the visitor engages */
  if (reduce) {
    [].forEach.call(document.querySelectorAll(".hx-road animateMotion"), function (m) {
      m.parentNode.removeChild(m);
    });
  } else {
    var roads = [];
    [].forEach.call(document.querySelectorAll(".hx-road animateMotion"), function (m) {
      var s = m.ownerSVGElement;
      if (s && roads.indexOf(s) < 0 && s.pauseAnimations) roads.push(s);
    });
    roads.forEach(function (s) {
      s.pauseAnimations();
    });
    onEngage(function () {
      roads.forEach(function (s) {
        s.unpauseAnimations();
      });
    });
  }

  /* ---------- website: drag-to-compare before / after ---------- */
  near($("hxCmp"), function () {
    var cmp = $("hxCmp");
    if (!cmp) return;
    var handle = cmp.querySelector(".hx-cmp-handle"),
      clipB = cmp.querySelector(".hx-ba-clip.before"),
      clipA = cmp.querySelector(".hx-ba-clip.after"),
      down = false,
      touched = false;
    // A label fades out once the divider covers most of it (layout px, so the
    // monitor's scale-to-fit transform doesn't matter).
    function labels(p) {
      var w = cmp.offsetWidth,
        x = (w * p) / 100,
        b = clipB && clipB.firstElementChild,
        a = clipA && clipA.firstElementChild;
      if (b) clipB.classList.toggle("is-off", x < b.offsetLeft + b.offsetWidth * 0.6);
      if (a) clipA.classList.toggle("is-off", w - x < w - a.offsetLeft - a.offsetWidth * 0.4);
    }
    function set(p) {
      p = Math.max(2, Math.min(98, p));
      cmp.style.setProperty("--pos", p + "%");
      handle.setAttribute("aria-valuenow", String(Math.round(p)));
      labels(p);
    }
    function fromEvent(e) {
      var r = cmp.getBoundingClientRect();
      set(((e.clientX - r.left) / r.width) * 100);
    }
    cmp.addEventListener("pointerdown", function (e) {
      down = true;
      touched = true;
      cmp.classList.add("is-drag");
      try {
        cmp.setPointerCapture(e.pointerId);
      } catch (err) {}
      fromEvent(e);
    });
    cmp.addEventListener("pointermove", function (e) {
      if (down) fromEvent(e);
    });
    function up() {
      down = false;
      cmp.classList.remove("is-drag");
    }
    cmp.addEventListener("pointerup", up);
    cmp.addEventListener("pointercancel", up);
    handle.addEventListener("keydown", function (e) {
      var now = parseFloat(handle.getAttribute("aria-valuenow")) || 50;
      if (e.key === "ArrowLeft" || e.key === "ArrowRight") {
        e.preventDefault();
        touched = true;
        set(now + (e.key === "ArrowLeft" ? -5 : 5));
      }
    });
    if (reduce) return;
    // One gentle hint so people see it can be dragged.
    onView(
      cmp,
      function () {
        var t0 = performance.now();
        function f(now) {
          if (touched) return;
          var t = (now - t0) / 1800;
          if (t >= 1) return set(50);
          set(50 + Math.sin(t * Math.PI * 2) * 14 * (1 - t));
          requestAnimationFrame(f);
        }
        setTimeout(function () {
          requestAnimationFrame(f);
        }, 500);
      },
      0.5,
    );
  });

  /* ---------- hero ---------- */
  (function () {
    var dataEl = $("hxHeroData");
    if (!dataEl) return;
    var list;
    try {
      list = JSON.parse(dataEl.textContent);
    } catch (e) {
      return;
    }
    if (!list || !list.length) return;

    // Google search plate
    var q = $("hxQuery"),
      tab = $("hxTabTitle"),
      client = document.querySelector(".hx-client"),
      ghosts = document.querySelectorAll(".hx-ghost"),
      rank = $("hxRank"),
      toast = $("hxToast"),
      tabs = [].slice.call(document.querySelectorAll(".hx-gtabs button")),
      panels = [].slice.call(document.querySelectorAll(".hx-gpanel")),
      cur = 0,
      paused = false,
      resumeT = null;

    function setText(id, v) {
      var el = $(id);
      if (el) el.textContent = v;
    }
    function setSrc(id, v) {
      var el = $(id);
      if (el) el.src = v;
    }
    function shortName(c) {
      return c.name.split(" ").slice(0, 2).join(" ");
    }
    var newsTpl = {
      School: ["Admissions: enquiry details and campus visits", "Campus life and activities at %s"],
      Hospital: ["Book an appointment: departments and timings", "Skin and dental care tips from %s"],
      "Real estate": ["Project update: floor plans and site visits", "Why homebuyers are shortlisting %s"],
      "Health tech": ["How digital vision therapy works", "%s for eye clinics: getting started"],
    };
    function paint(c) {
      setSrc("hxFav", c.logo);
      setText("hxSite", c.name);
      setText("hxCrumb", "https://www." + c.domain);
      setText("hxTitle", c.title);
      setText("hxSnip", c.snippet);
      if (tab) tab.textContent = c.kw + " - Google Search";
      // Overview
      setText("hxOvTxt", c.snippet);
      setSrc("hxOvFav", c.logo);
      setText("hxOvName", c.name);
      setText("hxOvDom", c.domain);
      // Maps
      setSrc("hxMapFav", c.logo);
      setText("hxMapName", c.name);
      setText("hxMapTag", c.tag + (c.city ? " · " + c.city : ""));
      // Images
      var imgs = $("hxImgs");
      if (imgs) {
        var pos = ["center", "left center", "right center", "center top"];
        var html =
          '<figure><img src="' + c.post + '" alt="" style="object-position:' + pos[0] + '"><figcaption>' + c.domain + "</figcaption></figure>" +
          '<figure class="logo"><img src="' + c.logo + '" alt=""></figure>' +
          '<figure><img src="' + c.post + '" alt="" style="object-position:' + pos[1] + ';transform:scale(1.6)"></figure>' +
          '<figure><img src="' + c.post + '" alt="" style="object-position:' + pos[2] + ';transform:scale(1.8)"></figure>' +
          '<figure><img src="' + c.post + '" alt="" style="object-position:' + pos[3] + ';transform:scale(1.3)"></figure>';
        imgs.innerHTML = html;
      }
      // News
      var news = $("hxNews");
      if (news) {
        var t = newsTpl[c.tag] || newsTpl.School;
        news.innerHTML = t
          .map(function (h, k) {
            return (
              '<article><div><span class="src"><img src="' + c.logo + '" alt="">' + c.domain + "</span><h4>" +
              h.replace("%s", shortName(c)) + "</h4><time>" + (k ? "Website update" : "From the official site") +
              '</time></div><img src="' + c.post + '" alt="" style="object-position:' + (k ? "right" : "center") + '"></article>'
            );
          })
          .join("");
      }
    }
    function setTab(name, user) {
      tabs.forEach(function (b) {
        var on = b.getAttribute("data-tab") === name;
        b.classList.toggle("on", on);
        b.setAttribute("aria-selected", on ? "true" : "false");
      });
      panels.forEach(function (p) {
        p.classList.toggle("is-on", p.getAttribute("data-panel") === name);
      });
      if (user) {
        paused = name !== "all";
        clearTimeout(resumeT);
        resumeT = setTimeout(function () {
          paused = false;
          setTab("all", false);
        }, 9000);
      }
    }
    tabs.forEach(function (b) {
      b.addEventListener("click", function () {
        setTab(b.getAttribute("data-tab"), true);
      });
    });
    // On phones the mock is scaled to ~60% and these tabs end up ~8px tall, too small to tap,
    // so there they act as part of the picture (they keep rotating on their own).
    var mqPhone = window.matchMedia ? window.matchMedia("(max-width: 639px)") : null;
    function tabsTappable() {
      var off = !!(mqPhone && mqPhone.matches);
      tabs.forEach(function (b) {
        b.disabled = off;
      });
    }
    tabsTappable();
    if (mqPhone) {
      if (mqPhone.addEventListener) mqPhone.addEventListener("change", tabsTappable);
      else if (mqPhone.addListener) mqPhone.addListener(tabsTappable);
    }
    paint(list[0]);

    function setRank(n) {
      rank.innerHTML = "#<b>" + n + "</b>";
    }
    function slot(el, n) {
      el.setAttribute("data-slot", String(n));
    }
    async function waitFree() {
      while (paused) await sleep(250);
    }
    async function typeText(t) {
      for (var i = 1; i <= t.length; i++) {
        q.textContent = t.slice(0, i);
        await sleep(42 + Math.random() * 46);
      }
    }
    async function erase() {
      var t = q.textContent;
      for (var i = t.length; i >= 0; i--) {
        q.textContent = t.slice(0, i);
        await sleep(16);
      }
    }
    function showToast(c) {
      if (!toast) return;
      setText("hxToastLead", "New " + c.lead.toLowerCase());
      setText("hxToastSrc", "via Google Search · just now");
      toast.classList.add("show");
      setTimeout(function () {
        toast.classList.remove("show");
      }, 2600);
    }
    async function serpLoop() {
      await sleep(1800);
      while (true) {
        await waitFree();
        cur = (cur + 1) % list.length;
        var c = list[cur];
        client.classList.remove("is-top");
        client.classList.add("is-fade");
        slot(ghosts[0], 0);
        slot(ghosts[1], 1);
        slot(client, 2);
        setRank(3);
        await erase();
        await typeText(c.kw);
        await sleep(300);
        paint(c);
        client.classList.remove("is-fade");
        await sleep(750);
        slot(client, 1);
        slot(ghosts[1], 2);
        setRank(2);
        await sleep(650);
        slot(client, 0);
        slot(ghosts[0], 1);
        setRank(1);
        client.classList.add("is-top");
        if (!paused) showToast(c);
        await sleep(3300);
      }
    }

    // Instagram phone
    var media = document.querySelector(".hx-phone .hx-media"),
      track = $("hxTrack"),
      like = $("hxLike"),
      likeBtn = document.querySelector(".hx-phone .hx-like-btn"),
      burst = $("hxBurst"),
      dotsBox = $("hxIgDots"),
      stories = document.querySelectorAll(".hx-story"),
      car = null;
    if (dotsBox) {
      list.forEach(function (_, k) {
        var d = document.createElement("i");
        if (!k) d.className = "on";
        dotsBox.appendChild(d);
      });
    }
    function setLiked(on) {
      if (!like) return;
      like.classList.remove("liked");
      void like.offsetWidth;
      if (on) like.classList.add("liked");
    }
    if (media && track) {
      car = hxCarousel(media, track, {
        onChange: function (n) {
          var c = list[n];
          setText("hxCount", n + 1 + "/" + list.length);
          setSrc("hxIgAv", c.logo);
          setText("hxIgName", c.name);
          setText("hxIgName2", c.name);
          setText("hxIgCap", c.caption);
          setLiked(false);
          [].forEach.call(dotsBox ? dotsBox.children : [], function (d, k) {
            d.className = k === n ? "on" : "";
          });
          [].forEach.call(stories, function (s, k) {
            s.classList.toggle("is-on", k === n % stories.length);
          });
        },
        onLike: function () {
          burstAt(burst);
          setLiked(true);
        },
      });
    }
    if (likeBtn) {
      likeBtn.addEventListener("click", function () {
        setLiked(!like.classList.contains("liked"));
      });
    }
    async function igLoop() {
      while (true) {
        await sleep(2400);
        if (car.idleFor() < 6000) continue;
        burstAt(burst);
        setLiked(true);
        await sleep(1500);
        if (car.idleFor() < 6000) continue;
        car.next();
      }
    }

    if (reduce || !client || !car) return;
    onView($("hxStage"), function () {
      serpLoop();
      igLoop();
    });
  })();
})();
