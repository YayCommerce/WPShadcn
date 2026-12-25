/**
 * Site color on the page itself: a small panel opened from the toolbar. A
 * choice shows at once, in this browser only, and goes along to other pages of
 * the site until it is saved or cancelled.
 *
 * Lives in a shadow root, so neither the site's styles nor the color being
 * tried change the panel.
 */
(function () {
  "use strict";

  var __ = wp.i18n.__;
  var sprintf = wp.i18n.sprintf;
  var _n = wp.i18n._n;
  var config = window.shadcnSiteColorPage;
  var model = window.shadcnSiteColor;

  var link = document.querySelector("#wp-admin-bar-shadcn-color > a");
  if (!link || !document.body.attachShadow || !document.adoptedStyleSheets) {
    return; // The link still opens the Site Editor.
  }

  // {id, settings, theme} as saved; null until asked for.
  var saved = null;
  // {seed, base} being tried, or null.
  var tried = null;
  // The settings to go back to after a save.
  var before = null;
  // "closed", "open", or "small" while a color is tried with the panel away.
  var view = "closed";
  var busy = false;
  var message = "";
  var host = null;
  var root = null;
  // {left, top} once the panel was dragged. Kept from page to page.
  var place = recall(config.key + ":place");

  function el(tag, props, children) {
    var node = document.createElement(tag);
    Object.keys(props || {}).forEach(function (name) {
      if (name === "onClick") {
        node.addEventListener("click", props[name]);
      } else if (name === "background") {
        node.style.background = props[name];
      } else if (props[name] !== false && props[name] !== null && props[name] !== undefined) {
        node.setAttribute(name, props[name] === true ? "" : props[name]);
      }
    });
    [].concat(children || []).forEach(function (child) {
      if (child) {
        node.appendChild(typeof child === "string" ? document.createTextNode(child) : child);
      }
    });
    return node;
  }

  function request(url, body) {
    return fetch(url, {
      method: body ? "POST" : "GET",
      credentials: "same-origin",
      headers: { "Content-Type": "application/json", "X-WP-Nonce": config.nonce },
      body: body ? JSON.stringify(body) : undefined,
    }).then(function (response) {
      return response.json().then(function (answer) {
        if (!response.ok) {
          throw new Error(answer && answer.message);
        }
        return answer;
      });
    });
  }

  function load() {
    return request(config.read).then(function (answer) {
      saved = answer;
      if (Array.isArray(saved.settings)) {
        saved.settings = {};
      }
    });
  }

  function settingsNow() {
    return tried ? model.choose(saved.settings, saved.theme, tried.seed, tried.base) : saved.settings;
  }

  // The color shown instead of the saved one. Not a <style>: when a list loads
  // its next page without a reload, WordPress turns off every style that the
  // new page doesn't have. Made in the head when a color came along.
  var sheet = window.shadcnSiteColorTry || new CSSStyleSheet();
  if (document.adoptedStyleSheets.indexOf(sheet) < 0) {
    document.adoptedStyleSheets = document.adoptedStyleSheets.concat(sheet);
  }

  /** Turn the colors the page was sent with off or on. */
  function mute(off) {
    document.querySelectorAll("#shadcn-site-color-inline-css").forEach(function (style) {
      if (style.sheet && style.sheet.disabled !== off) {
        style.sheet.disabled = off;
      }
    });
  }

  // The same loading turns them on again, right before it changes the page.
  var watcher = new MutationObserver(function () {
    mute(true);
  });

  function hold(on) {
    watcher.disconnect();
    mute(on);
    if (on) {
      watcher.observe(document.documentElement, { childList: true, subtree: true, characterData: true });
    }
  }

  /** Show the page in these settings, or, for null, as it was sent. */
  function paint(settings) {
    sheet.replaceSync(settings ? model.css(settings, saved.theme, config.textRules) : "");
    hold(!!settings);
  }

  // Storage can be switched off: then a color is tried on this page only.
  function remember() {
    try {
      if (tried) {
        window.sessionStorage.setItem(
          config.key,
          JSON.stringify({
            seed: tried.seed,
            base: tried.base,
            view: view,
            css: model.css(settingsNow(), saved.theme, config.textRules),
          })
        );
      } else {
        window.sessionStorage.removeItem(config.key);
      }
    } catch (e) {} // eslint-disable-line no-empty
  }

  function recall(key) {
    try {
      return JSON.parse(window.sessionStorage.getItem(key));
    } catch (e) {
      return null;
    }
  }

  function choose(seed, base) {
    var stored = model.read(saved.settings, saved.theme);
    tried = { seed: seed, base: base };
    message = "";
    // Back at what is saved: nothing to save.
    if (!stored.byHand && (stored.seed || model.BLACK) === seed && (stored.base === base || (stored.isBlack && base === "tinted"))) {
      tried = null;
    }
    paint(settingsNow());
    remember();
    draw();
  }

  function cancel() {
    tried = null;
    remember();
    paint(before ? saved.settings : null);
    view = "closed";
    draw();
    link.focus();
  }

  function fail(error) {
    busy = false;
    message = (error && error.message) || __("The color could not be saved. Please try again.", "shadcn");
    view = "open";
    draw();
  }

  function store(settings) {
    return request(config.save + saved.id, { settings: settings }).then(function () {
      saved.settings = settings;
      tried = null;
      busy = false;
      remember();
      paint(saved.settings);
    });
  }

  function save() {
    var wanted = tried;
    busy = true;
    message = "";
    draw();
    // The styles as they are now: someone may have changed others meanwhile.
    load()
      .then(function () {
        before = saved.settings;
        return store(model.choose(saved.settings, saved.theme, wanted.seed, wanted.base));
      })
      .then(function () {
        view = "saved";
        draw();
      })
      .catch(fail);
  }

  function undo() {
    busy = true;
    draw();
    store(before)
      .then(function () {
        before = null;
        view = "open";
        draw();
      })
      .catch(fail);
  }

  function close() {
    view = tried ? "small" : "closed";
    remember();
    draw();
    if (!tried) {
      link.focus();
    }
  }

  function button(label, kind, onClick, disabled) {
    return el("button", { type: "button", class: kind, onClick: onClick, disabled: !!disabled, "aria-busy": busy && kind === "primary" }, label);
  }

  function setMode(dark) {
    document.documentElement.classList.toggle("dark", dark);
    document.documentElement.style.colorScheme = dark ? "dark" : "light";
    draw();
  }

  function swatch(name, color, isOn, onClick) {
    return el("button", {
      type: "button",
      class: "swatch" + (isOn ? " is-on" : ""),
      background: color,
      title: name,
      "aria-label": name,
      "aria-pressed": isOn ? "true" : "false",
      "data-key": name,
      onClick: onClick,
    });
  }

  function anyColor(now) {
    var input = el("input", { type: "color", value: now.seed || "#2563eb", "aria-label": __("Any color", "shadcn") });
    var timer;
    input.addEventListener("input", function () {
      // Dragging sends many: the page follows the last. Not drawn anew, which
      // would close the browser's color window.
      clearTimeout(timer);
      timer = setTimeout(function () {
        tried = { seed: input.value.toLowerCase(), base: now.nextBase };
        paint(settingsNow());
        remember();
      }, 60);
    });
    input.addEventListener("change", function () {
      clearTimeout(timer);
      choose(input.value.toLowerCase(), now.nextBase);
    });
    return el(
      "label",
      {
        class: "swatch any" + (now.isListed ? "" : " is-on"),
        background: now.isListed ? null : now.seed,
        title: __("Any color", "shadcn"),
      },
      input
    );
  }

  function panel() {
    var now = model.read(settingsNow(), saved.theme);
    var handmade = model.read(saved.settings, saved.theme).byHand;
    var isDark = document.documentElement.classList.contains("dark");

    return [
      el("h3", {}, __("Main color", "shadcn")),
      el("div", { class: "swatches" }, [
        swatch(__("Black and white, the theme’s own", "shadcn"), model.BLACK, now.isBlack && !now.byHand, function () {
          choose(model.BLACK, now.base);
        }),
      ]
        .concat(
          model.COLORS.map(function (item) {
            return swatch(item.name, item.color, now.seed === item.color, function () {
              choose(item.color, now.nextBase);
            });
          })
        )
        .concat(anyColor(now))),
      now.isListed ? null : el("p", { class: "code" }, now.seed.toUpperCase()),
      handmade
        ? el(
            "p",
            { class: "warning" },
            sprintf(
              /* translators: %d: number of colors. */
              _n(
                "You changed %d color by hand under Styles. Saving a color here replaces it.",
                "You changed %d colors by hand under Styles. Saving a color here replaces them.",
                handmade,
                "shadcn"
              ),
              handmade
            )
          )
        : null,
      el("h3", {}, __("Show the site in", "shadcn")),
      el(
        "div",
        { class: "modes" },
        [false, true].map(function (dark) {
          return el(
            "button",
            {
              type: "button",
              class: "mode" + (isDark === dark ? " is-on" : ""),
              "aria-pressed": isDark === dark ? "true" : "false",
              "data-key": dark ? "dark" : "light",
              onClick: function () {
                setMode(dark);
              },
            },
            dark ? __("Dark", "shadcn") : __("Light", "shadcn")
          );
        })
      ),
      el(
        "p",
        { class: "hint" },
        tried
          ? __("Only you see this color. Look at other pages too, it goes along.", "shadcn")
          : __("Pick a color to see this page in it.", "shadcn")
      ),
      // Base colors are there: few change them, and here they crowd the page out.
      el("p", {}, el("a", { href: link.href }, __("More options in the editor", "shadcn"))),
    ];
  }

  /** Put the panel where it was dragged, always within the window. Small screens have it at the bottom. */
  function arrange() {
    var box = root && root.querySelector(".panel");
    if (!box) {
      return;
    }
    var free = place && !window.matchMedia("(max-width: 782px)").matches;
    if (free) {
      // Not under the toolbar, and with room for its title, colors and buttons.
      place.left = Math.max(0, Math.min(place.left, window.innerWidth - box.offsetWidth));
      place.top = Math.max(32, Math.min(place.top, window.innerHeight - 200));
    }
    box.style.left = free ? place.left + "px" : "";
    box.style.top = free ? place.top + "px" : "";
    box.style.right = free ? "auto" : "";
    box.style.maxHeight = free ? "calc(100vh - " + (place.top + 16) + "px)" : "";
  }

  function drag(event) {
    if (event.button !== 0 || event.target.closest("button") || window.matchMedia("(max-width: 782px)").matches) {
      return;
    }
    var head = event.currentTarget;
    var box = head.parentNode.getBoundingClientRect();
    var x = event.clientX - box.left;
    var y = event.clientY - box.top;
    event.preventDefault(); // No text is selected on the way.
    head.setPointerCapture(event.pointerId);

    function move(to) {
      place = { left: to.clientX - x, top: to.clientY - y };
      arrange();
    }
    function drop() {
      head.removeEventListener("pointermove", move);
      try {
        window.sessionStorage.setItem(config.key + ":place", JSON.stringify(place));
      } catch (e) {} // eslint-disable-line no-empty
    }
    head.addEventListener("pointermove", move);
    head.addEventListener("pointerup", drop, { once: true });
    head.addEventListener("pointercancel", drop, { once: true });
  }

  function draw() {
    if (!host) {
      host = document.createElement("div");
      host.id = "shadcn-site-color-panel";
      // Out of the page also before its styles are there.
      host.style.cssText = "position:fixed;top:0;right:0;z-index:99998";
      root = host.attachShadow({ mode: "open" });
      root.appendChild(el("link", { rel: "stylesheet", href: config.css }));
      root.appendChild(el("div", {}));
      document.body.appendChild(host);
      window.addEventListener("resize", arrange);
      // Its size is known once its styles are there.
      root.firstChild.addEventListener("load", arrange);
      root.addEventListener("keydown", function (event) {
        if (event.key === "Escape" && !busy) {
          close();
        }
      });
    }

    // Drawn anew each time: put the focus back on the same button.
    var focused = root.activeElement && root.activeElement.getAttribute("data-key");
    var title = __("Site Color", "shadcn");
    var content = null;

    if (view === "small") {
      content = el("div", { class: "bar", role: "region", "aria-label": title }, [
        el("span", {}, __("You’re trying a new color", "shadcn")),
        button(__("Save", "shadcn"), "primary", save, busy),
        button(__("Change", "shadcn"), "plain", open, busy),
        button(__("Cancel", "shadcn"), "plain", cancel, busy),
      ]);
    } else if (view === "saved") {
      content = el("div", { class: "bar", role: "status" }, [
        el("span", {}, __("Saved. Visitors see the new color. If your site uses a cache, clear it.", "shadcn")),
        button(__("Undo", "shadcn"), "plain", undo, busy),
        button(
          __("Done", "shadcn"),
          "primary",
          function () {
            view = "closed";
            draw();
            link.focus();
          },
          busy
        ),
      ]);
    } else if (view === "open") {
      content = el("div", { class: "panel", role: "dialog", "aria-label": title }, [
        el("div", { class: "head" }, [
          el("h2", {}, title),
          el("button", { type: "button", class: "close", "aria-label": __("Close", "shadcn"), "data-key": "close", onClick: close }, "✕"),
        ]),
        el(
          "div",
          { class: "body" },
          (saved ? panel() : [el("p", { class: "hint" }, message ? "" : __("Loading…", "shadcn"))]).concat(
            message ? el("p", { class: "warning", role: "alert" }, message) : null
          )
        ),
        saved
          ? el("div", { class: "foot" }, [
              button(__("Save", "shadcn"), "primary", save, busy || !tried),
              button(__("Cancel", "shadcn"), "plain", cancel, busy),
              button(
                __("Reset", "shadcn"),
                "plain reset",
                function () {
                  choose(model.BLACK, "plain");
                },
                busy || model.css(settingsNow(), saved.theme, "") === model.css({}, saved.theme, "")
              ),
            ])
          : null,
      ]);
    }

    root.lastChild.replaceWith(el("div", {}, content));
    var head = root.querySelector(".head");
    if (head) {
      head.addEventListener("pointerdown", drag);
      arrange();
    }
    var again = focused && root.querySelector('[data-key="' + focused + '"]:not(:disabled)');
    if (again) {
      again.focus({ preventScroll: true });
    }
  }

  function open() {
    view = "open";
    message = "";
    draw();
    root.querySelector(".close").focus({ preventScroll: true });
    if (saved) {
      remember();
      return;
    }
    load().then(draw, function (error) {
      message = (error && error.message) || __("The colors could not be loaded. Please try again.", "shadcn");
      draw();
    });
  }

  link.addEventListener("click", function (event) {
    // Another tab or window: the Site Editor, as the link says.
    if (event.ctrlKey || event.metaKey || event.shiftKey) {
      return;
    }
    event.preventDefault();
    if (view === "open") {
      close();
    } else {
      open();
    }
  });

  // A color being tried on the page before.
  var kept = recall(config.key);
  if (kept && kept.seed && kept.base) {
    hold(!!window.shadcnSiteColorTry);
    load().then(
      function () {
        tried = { seed: kept.seed, base: kept.base };
        view = kept.view === "open" ? "open" : "small";
        paint(settingsNow());
        draw();
      },
      function () {
        // Not to be saved now: then it shouldn't be shown either.
        tried = null;
        remember();
        paint(null);
      }
    );
  }
})();
