/**
 * Site color — a panel in the Site Editor: pick one color, see the whole
 * site in it, save.
 *
 * Every choice is an edit of the user's global styles. The canvas, Undo, the
 * editor's own Save button and the style revisions work without help.
 */
(function () {
  "use strict";

  var el = wp.element.createElement;
  var Fragment = wp.element.Fragment;
  var useState = wp.element.useState;
  var useEffect = wp.element.useEffect;
  var useRef = wp.element.useRef;
  var useSelect = wp.data.useSelect;
  var __ = wp.i18n.__;
  var sprintf = wp.i18n.sprintf;
  var _n = wp.i18n._n;
  var Button = wp.components.Button;
  var ColorPicker = wp.components.ColorPicker;
  var Dropdown = wp.components.Dropdown;
  var Notice = wp.components.Notice;

  var NAME = "shadcn-site-color";

  var model = window.shadcnSiteColor;
  var BLACK = model.BLACK;

  /** The user's global styles as edited, and the theme's own, once both are loaded. */
  function useStyles() {
    return useSelect(function (select) {
      var core = select("core");
      var id = core.__experimentalGetCurrentGlobalStylesId();
      var record = id ? core.getEditedEntityRecord("root", "globalStyles", id) : null;
      var base = core.__experimentalGetCurrentThemeBaseGlobalStyles();
      return {
        id: id,
        settings: record && record.settings && !Array.isArray(record.settings) ? record.settings : {},
        ready: !!(record && base),
        base: (base && base.settings && base.settings.color && base.settings.color.palette && base.settings.color.palette.theme) || [],
        dirty: id ? core.hasEditsForEntityRecord("root", "globalStyles", id) : false,
        saving: id ? core.isSavingEntityRecord("root", "globalStyles", id) : false,
      };
    }, []);
  }

  /** Dark or light in the canvas. The editor can draw it anew, so it is set again. */
  function useCanvasMode(mode) {
    useEffect(
      function () {
        function set(value) {
          var frame = document.querySelector('iframe[name="editor-canvas"]');
          var body = frame && frame.contentDocument && frame.contentDocument.body;
          if (body && body.dataset.siteColorMode !== value) {
            body.dataset.siteColorMode = value;
          }
        }
        set(mode);
        if (mode !== "dark") {
          return undefined;
        }
        var timer = setInterval(function () {
          set("dark");
        }, 500);
        return function () {
          clearInterval(timer);
          set("light");
        };
      },
      [mode]
    );
  }

  function Choice(props) {
    return el(
      "div",
      { className: "shadcn-site-color__group", role: "group", "aria-label": props.label },
      el("h3", null, props.label),
      el(
        "div",
        { className: "shadcn-site-color__choice" },
        props.options.map(function (option) {
          return el(
            Button,
            {
              key: option.value,
              variant: props.value === option.value ? "primary" : "secondary",
              "aria-pressed": props.value === option.value,
              disabled: props.disabled,
              onClick: function () {
                props.onChange(option.value);
              },
            },
            option.label
          );
        })
      )
    );
  }

  function Panel() {
    var styles = useStyles();
    var now = model.read(styles.settings, styles.base);
    var seed = now.seed;
    var isBlack = now.isBlack;
    var base = now.base;
    var nextBase = now.nextBase;
    var isListed = now.isListed;
    var byHand = now.byHand;
    var m = useState("light");
    var mode = m[0], setMode = m[1];
    var timerRef = useRef(null);
    useCanvasMode(mode);

    function choose(color, grays) {
      wp.data.dispatch("core").editEntityRecord("root", "globalStyles", styles.id, {
        settings: model.choose(styles.settings, styles.base, color, grays),
      });
    }

    function save() {
      var notices = wp.data.dispatch("core/notices");
      wp.data
        .dispatch("core")
        .saveEditedEntityRecord("root", "globalStyles", styles.id, { throwOnError: true })
        .then(
          function () {
            notices.createSuccessNotice(__("Your site has its new color.", "shadcn"), { type: "snackbar" });
          },
          function (error) {
            notices.createErrorNotice((error && error.message) || __("The color could not be saved. Please try again.", "shadcn"));
          }
        );
    }

    function swatch(name, color, isOn, onClick, extra) {
      return el(
        "button",
        Object.assign(
          {
            type: "button",
            key: name,
            className: "shadcn-site-color__swatch" + (isOn ? " is-on" : ""),
            style: color ? { background: color } : undefined,
            "aria-label": name,
            "aria-pressed": isOn,
            title: name,
            disabled: !styles.ready,
            onClick: onClick,
          },
          extra
        )
      );
    }

    return el(
      "div",
      { className: "shadcn-site-color" },
      el(
        "div",
        { className: "shadcn-site-color__group", role: "group", "aria-label": __("Main color", "shadcn") },
        el("h3", null, __("Main color", "shadcn")),
        el("p", { className: "shadcn-site-color__hint" }, __("Pick one color. Buttons and links take it, and the rest of the site follows.", "shadcn")),
        el(
          "div",
          { className: "shadcn-site-color__swatches" },
          swatch(__("Black and white, the theme’s own", "shadcn"), BLACK, isBlack && !byHand, function () {
            choose(BLACK, base);
          }),
          model.COLORS.map(function (item) {
            return swatch(item.name, item.color, seed === item.color, function () {
              choose(item.color, nextBase);
            });
          }),
          el(Dropdown, {
            popoverProps: { placement: "left-start" },
            renderToggle: function (toggle) {
              return swatch(
                __("Any color", "shadcn"),
                isListed ? "" : seed,
                !isListed,
                toggle.onToggle,
                { className: "shadcn-site-color__swatch is-any" + (isListed ? "" : " is-on"), "aria-expanded": toggle.isOpen }
              );
            },
            renderContent: function () {
              return el(ColorPicker, {
                color: seed || "#2563eb",
                enableAlpha: false,
                onChange: function (color) {
                  // Dragging sends many: the site follows the last.
                  clearTimeout(timerRef.current);
                  timerRef.current = setTimeout(function () {
                    if (/^#[0-9a-f]{6}$/i.test(color)) {
                      choose(color.toLowerCase(), nextBase);
                    }
                  }, 60);
                },
              });
            },
          })
        ),
        seed && !isListed ? el("p", { className: "shadcn-site-color__code" }, seed.toUpperCase()) : null
      ),
      byHand
        ? el(
            Notice,
            { status: "warning", isDismissible: false },
            sprintf(
              /* translators: %d: number of colors. */
              _n(
                "You changed %d color by hand under Styles. Picking a color here replaces it.",
                "You changed %d colors by hand under Styles. Picking a color here replaces them.",
                byHand,
                "shadcn"
              ),
              byHand
            )
          )
        : null,
      el(
        "div",
        { className: "shadcn-site-color__group", role: "group", "aria-label": __("Base color", "shadcn") },
        el("h3", null, __("Base color", "shadcn")),
        el("p", { className: "shadcn-site-color__hint" }, __("Backgrounds, borders and quiet text", "shadcn")),
        el(
          "div",
          { className: "shadcn-site-color__bases" },
          model.BASES.map(function (item) {
            var follows = item.value === "tinted";
            return el(
              "button",
              {
                type: "button",
                key: item.value,
                className: "shadcn-site-color__base" + (base === item.value ? " is-on" : ""),
                "aria-pressed": base === item.value,
                // Black and white has no color to follow.
                disabled: !styles.ready || (follows && isBlack),
                onClick: function () {
                  choose(isBlack ? BLACK : seed, item.value);
                },
              },
              el("span", {
                style: { background: follows ? (isBlack ? "#d4d4d4" : seed) : window.shadcnPalette.toneColor(item.value) },
                "aria-hidden": true,
              }),
              item.name
            );
          })
        )
      ),
      el(Choice, {
        label: __("Show the site in", "shadcn"),
        value: mode,
        options: [
          { value: "light", label: __("Light", "shadcn") },
          { value: "dark", label: __("Dark", "shadcn") },
        ],
        onChange: setMode,
      }),
      el(
        "p",
        { className: "shadcn-site-color__hint" },
        __("Text and buttons stay readable on every color. Visitors see the change once you save.", "shadcn")
      ),
      el(
        "div",
        { className: "shadcn-site-color__actions" },
        el(
          Button,
          { variant: "primary", disabled: !styles.dirty || styles.saving, isBusy: styles.saving, onClick: save },
          __("Save", "shadcn")
        ),
        el(
          Button,
          {
            variant: "tertiary",
            disabled: (!seed && !byHand) || styles.saving,
            onClick: function () {
              choose(BLACK, "plain");
            },
          },
          __("Reset", "shadcn")
        )
      )
    );
  }

  // A drop: one color that spreads.
  var ICON = el(
    "svg",
    { width: 24, height: 24, viewBox: "0 0 24 24", "aria-hidden": true, focusable: "false" },
    el("path", {
      d: "M12 3.5s6 6.2 6 10.6a6 6 0 0 1-12 0C6 9.7 12 3.5 12 3.5z",
      fill: "none",
      stroke: "currentColor",
      strokeWidth: 1.6,
      strokeLinejoin: "round",
    }),
    el("path", { d: "M12 17.5a3.4 3.4 0 0 0 3.4-3.4H12z", fill: "currentColor" })
  );

  wp.plugins.registerPlugin(NAME, {
    icon: ICON,
    render: function () {
      useEffect(function () {
        if (window.shadcnSiteColorOpen) {
          window.shadcnSiteColorOpen = false;
          wp.data.dispatch("core/interface").enableComplementaryArea("core", NAME + "/" + NAME);
        }
      }, []);

      return el(
        Fragment,
        null,
        el(wp.editor.PluginSidebarMoreMenuItem, { target: NAME, icon: ICON }, __("Site Color", "shadcn")),
        el(
          wp.editor.PluginSidebar,
          { name: NAME, icon: ICON, title: __("Site Color", "shadcn") },
          el(Panel, null)
        )
      );
    },
  });
})();
