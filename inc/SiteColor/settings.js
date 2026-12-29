/**
 * What the two Site Color panels share, the one in the Site Editor and the one
 * on the page: the choices, and how a choice is kept in the user's global
 * styles. Nothing here touches the page or the server.
 */
(function () {
  "use strict";

  var __ = wp.i18n.__;

  var COLORS = [
    { name: __("Blue", "shadcn"), color: "#2563eb" },
    { name: __("Violet", "shadcn"), color: "#7c3aed" },
    { name: __("Rose", "shadcn"), color: "#e11d48" },
    { name: __("Orange", "shadcn"), color: "#ea580c" },
    { name: __("Yellow", "shadcn"), color: "#eab308" },
    { name: __("Green", "shadcn"), color: "#16803c" },
    { name: __("Teal", "shadcn"), color: "#0f766e" },
    { name: __("Olive", "shadcn"), color: "#5b6b1e" },
    { name: __("Plum", "shadcn"), color: "#86198f" },
    { name: __("Cocoa", "shadcn"), color: "#7c4a21" },
  ];

  // The theme's own.
  var BLACK = "#171717";

  // Shadcn's base colors, after the one that follows the main color.
  var BASES = [
    { value: "tinted", name: __("Match color", "shadcn") },
    { value: "plain", name: __("Neutral", "shadcn") },
    { value: "stone", name: __("Stone", "shadcn") },
    { value: "zinc", name: __("Zinc", "shadcn") },
    { value: "mauve", name: __("Mauve", "shadcn") },
    { value: "olive", name: __("Olive", "shadcn") },
    { value: "mist", name: __("Mist", "shadcn") },
    { value: "taupe", name: __("Taupe", "shadcn") },
  ];

  function ownPalette(settings) {
    return (settings.color && settings.color.palette && settings.color.palette.theme) || null;
  }

  function siteColor(settings) {
    return (settings.custom && settings.custom.siteColor) || null;
  }

  /**
   * @param {Object} settings The user's global settings.
   * @param {Array}  theme    The theme's own palette.
   * @return {{seed: string, isBlack: boolean, base: string, nextBase: string, isListed: boolean, byHand: number}}
   *         What is chosen: `nextBase` goes with the next main color, `byHand` counts colors changed under Styles.
   */
  function read(settings, theme) {
    var stored = siteColor(settings);
    var chosen = stored && stored.seed ? stored : null;
    var own = ownPalette(settings);
    var seed = chosen ? chosen.seed : "";
    var isBlack = !seed || seed === BLACK;
    var base = chosen ? chosen.grays : "plain";
    return {
      seed: seed,
      isBlack: isBlack,
      base: base,
      // A color picked first brings its grays along.
      nextBase: chosen && !(isBlack && base === "tinted") ? base : "tinted",
      isListed:
        isBlack ||
        COLORS.some(function (item) {
          return item.color === seed;
        }),
      byHand:
        !chosen && own
          ? own.filter(function (entry) {
              return !theme.some(function (item) {
                return item.slug === entry.slug && item.color.toLowerCase() === String(entry.color).toLowerCase();
              });
            }).length
          : 0,
    };
  }

  function blank(colors) {
    var none = {};
    Object.keys(colors || {}).forEach(function (slug) {
      none[slug] = "initial";
    });
    return none;
  }

  /** The settings with this palette, or, for null, the theme's own. */
  function withPalette(settings, palette, kept) {
    var next = Object.assign({}, settings);
    var color = Object.assign({}, next.color);
    var lists = Object.assign({}, color.palette);
    var custom = Object.assign({}, next.custom);
    if (palette) {
      lists.theme = palette;
      custom.siteColor = kept;
    } else {
      delete lists.theme;
      if (custom.siteColor) {
        // Not deleted: the editor also holds the styles it was opened with,
        // and they would show again. "initial" stands over them and lets the
        // stylesheets' own values through.
        custom.siteColor = {
          seed: "",
          light: blank(custom.siteColor.light),
          dark: blank(custom.siteColor.dark),
        };
      }
    }
    color.palette = lists;
    next.color = color;
    next.custom = custom;
    return next;
  }

  /**
   * The settings with another color.
   *
   * @param {Object} settings The user's global settings.
   * @param {Array}  theme    The theme's own palette.
   * @param {string} seed     "#rrggbb", lower case.
   * @param {string} base     A value of BASES.
   */
  function choose(settings, theme, seed, base) {
    // Black on neutral grays is the theme's own look: then nothing of ours stays.
    if (seed === BLACK && (base === "plain" || base === "tinted")) {
      return withPalette(settings, null);
    }
    var made = window.shadcnPalette.palette(seed, base);
    var rest = Object.assign({}, made.light);
    var palette = theme.map(function (entry) {
      delete rest[entry.slug];
      return made.light[entry.slug] ? Object.assign({}, entry, { color: made.light[entry.slug] }) : entry;
    });
    return withPalette(settings, palette, { seed: seed, grays: base, light: rest, dark: made.dark });
  }

  /**
   * CSS that shows a page in these settings' colors, over those it was sent
   * with. What the settings leave to the theme's stylesheet isn't in it.
   */
  function css(settings, theme, textRules) {
    var kept = siteColor(settings) || {};
    var light = {};
    (ownPalette(settings) || theme).forEach(function (entry) {
      light[entry.slug] = entry.color;
    });
    Object.assign(light, kept.light);

    function rule(selector, colors) {
      var lines = Object.keys(colors || {}).filter(function (slug) {
        return /^#[0-9a-f]{6}$/i.test(colors[slug]);
      });
      return lines.length
        ? selector +
            "{" +
            lines
              .map(function (slug) {
                return "--wp--preset--color--" + slug + ":" + colors[slug];
              })
              .join(";") +
            "}"
        : "";
    }

    return (
      rule("html:root:root:not(.dark)", light) +
      rule("html.dark:root:root", kept.dark) +
      (kept.seed ? textRules : "")
    );
  }

  window.shadcnSiteColor = { COLORS: COLORS, BLACK: BLACK, BASES: BASES, read: read, choose: choose, css: css };
})();
