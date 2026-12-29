/**
 * One color → the site's whole palette, for light and dark.
 *
 * Works in OKLCH, where the same lightness looks equally light in every hue,
 * so one set of steps suits all colors. Text is then checked against what it
 * stands on and moved until it reads (WCAG contrast 4.5).
 *
 * No WordPress in here: window.shadcnPalette, and module.exports for tests.
 */
(function () {
  "use strict";

  var READABLE = 4.5;

  function clamp(value, low, high) {
    return Math.min(high, Math.max(low, value));
  }

  function toLinear(c) {
    return c <= 0.04045 ? c / 12.92 : Math.pow((c + 0.055) / 1.055, 2.4);
  }

  function fromLinear(c) {
    return c <= 0.0031308 ? 12.92 * c : 1.055 * Math.pow(c, 1 / 2.4) - 0.055;
  }

  /** "#rrggbb" → [r, g, b], linear, 0 to 1. */
  function readHex(hex) {
    var value = parseInt(hex.slice(1), 16);
    return [value >> 16, (value >> 8) & 255, value & 255].map(function (part) {
      return toLinear(part / 255);
    });
  }

  function toOklch(hex) {
    var c = readHex(hex);
    var l = Math.cbrt(0.4122214708 * c[0] + 0.5363325363 * c[1] + 0.0514459929 * c[2]);
    var m = Math.cbrt(0.2119034982 * c[0] + 0.6806995451 * c[1] + 0.1073969566 * c[2]);
    var s = Math.cbrt(0.0883024619 * c[0] + 0.2817188376 * c[1] + 0.6299787005 * c[2]);
    var a = 1.9779984951 * l - 2.428592205 * m + 0.4505937099 * s;
    var b = 0.0259040371 * l + 0.7827717662 * m - 0.808675766 * s;
    return {
      l: 0.2104542553 * l + 0.793617785 * m - 0.0040720468 * s,
      c: Math.sqrt(a * a + b * b),
      h: Math.atan2(b, a),
    };
  }

  function oklchToRgb(l, c, h) {
    var a = c * Math.cos(h);
    var b = c * Math.sin(h);
    var x = Math.pow(l + 0.3963377774 * a + 0.2158037573 * b, 3);
    var y = Math.pow(l - 0.1055613458 * a - 0.0638541728 * b, 3);
    var z = Math.pow(l - 0.0894841775 * a - 1.291485548 * b, 3);
    return [
      4.0767416621 * x - 3.3077115913 * y + 0.2309699292 * z,
      -1.2684380046 * x + 2.6097574011 * y - 0.3413193965 * z,
      -0.0041960863 * x - 0.7034186147 * y + 1.707614701 * z,
    ];
  }

  /** A color a screen can show: paler until it can. */
  function fromOklch(l, c, h) {
    var rgb = oklchToRgb(l, c, h);
    while (
      c > 0.001 &&
      rgb.some(function (part) {
        return part < -0.0005 || part > 1.0005;
      })
    ) {
      c -= 0.004;
      rgb = oklchToRgb(l, Math.max(c, 0), h);
    }
    return (
      "#" +
      rgb
        .map(function (part) {
          return ("0" + Math.round(fromLinear(clamp(part, 0, 1)) * 255).toString(16)).slice(-2);
        })
        .join("")
    );
  }

  function luminance(hex) {
    var c = readHex(hex);
    return 0.2126 * c[0] + 0.7152 * c[1] + 0.0722 * c[2];
  }

  function contrast(one, other) {
    var a = luminance(one);
    var b = luminance(other);
    return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
  }

  /** The color at this lightness, or as far from it as reading on all of `on` takes. */
  function readable(l, c, h, on) {
    var darker = luminance(on[0]) > 0.18;
    var color = fromOklch(l, c, h);
    while (
      on.some(function (background) {
        return contrast(color, background) < READABLE;
      }) &&
      l > 0 &&
      l < 1
    ) {
      l = clamp(l + (darker ? -0.01 : 0.01), 0, 1);
      color = fromOklch(l, c, h);
    }
    return color;
  }

  /** Light or dark text for a button of this color: light when both can be read. */
  function textOn(color, c, h) {
    var light = ["#fafafa", "#ffffff"].filter(function (white) {
      // A little to spare: distinct() may still move it by a shade.
      return contrast(white, color) >= READABLE + 0.02;
    })[0];
    if (light) {
      return light;
    }
    var dark = fromOklch(0.17, Math.min(c * 0.3, 0.04), h);
    if (contrast(dark, color) >= READABLE) {
      return dark;
    }
    return contrast("#ffffff", color) > contrast("#000000", color) ? "#ffffff" : "#000000";
  }

  /**
   * WordPress finds a palette entry by its color, so two may not be the same:
   * a repeated one gets the next free shade of blue, which nobody sees.
   */
  function distinct(colors) {
    var seen = {};
    Object.keys(colors).forEach(function (slug) {
      var value = parseInt(colors[slug].slice(1), 16);
      var step = (value & 255) < 128 ? 1 : -1;
      while (seen[value]) {
        value += step;
      }
      seen[value] = true;
      colors[slug] = "#" + ("00000" + value.toString(16)).slice(-6);
    });
    return colors;
  }

  /**
   * Shadcn's base colors: chroma and hue in degrees of their middle step.
   * On light surfaces ours are a little stronger, to be seen at all.
   */
  var TONES = {
    stone: [0.013, 58],
    zinc: [0.016, 286],
    mauve: [0.034, 322.5],
    olive: [0.031, 107],
    mist: [0.021, 213.5],
    taupe: [0.021, 43],
  };

  /**
   * @param {string} color "#rrggbb".
   * @param {string} base  The grays: "tinted" leans them towards the color,
   *                       "plain" doesn't, or one of TONES.
   * @return {{light: Object, dark: Object}} Colors by slug: the theme's palette,
   *         then those that aren't in it: primary-text, border, input, ring and the sidebar's.
   */
  function palette(color, base) {
    var seed = toOklch(color);
    var h = seed.h;
    // How strong the color is; a gray has none, whatever its hue says.
    var strength = seed.c < 0.02 ? 0 : seed.c;
    var tone = TONES[base];
    var grayHue = tone ? (tone[1] * Math.PI) / 180 : h;
    // For the grays: also a pale color tints, and a loud one doesn't shout.
    var tint = tone ? tone[0] * 2.2 : base === "tinted" && strength ? clamp(strength, 0.08, 0.16) : 0;
    var quiet = tone ? tone[0] : tint * 0.2;

    function gray(l, share) {
      return fromOklch(l, tint * share, grayHue);
    }

    function mode(steps, primary) {
      var bg = gray(steps.background, steps.backgroundTint);
      var card = gray(steps.card, steps.cardTint);
      var popover = gray(steps.popover, steps.cardTint);
      var secondary = gray(steps.secondary, 0.14);
      var muted = gray(steps.muted, 0.12);
      var accent = gray(steps.accent, 0.3);
      var code = gray(steps.code, 0.06);
      var text = gray(steps.text, 0.15);
      // What quiet text and links stand on.
      var surfaces = [bg, card, popover, secondary, muted, accent, code];
      var border = gray(steps.border, 0.1);
      var ring = gray(steps.ring, 0.6);
      var result = distinct({
        background: bg,
        foreground: text,
        card: card,
        "card-foreground": text,
        popover: popover,
        "popover-foreground": text,
        primary: primary,
        "primary-foreground": textOn(primary, strength, h),
        secondary: secondary,
        "secondary-foreground": text,
        muted: muted,
        "muted-foreground": readable(steps.quiet, quiet, grayHue, surfaces),
        accent: accent,
        "accent-foreground": readable(steps.accentText, tint * 0.6, grayHue, [accent]),
        destructive: steps.destructive,
        "destructive-foreground": steps.destructiveText,
        code: code,
        "code-foreground": text,
      });
      var own = toOklch(primary);
      return Object.assign(result, {
        // For links and buttons without a background: the primary color, or a
        // stronger shade of it.
        "primary-text": surfaces.every(function (background) {
          return contrast(primary, background) >= READABLE;
        })
          ? primary
          : readable(own.l, own.c, own.h, surfaces),
        border: border,
        input: border,
        ring: ring,
        sidebar: code,
        "sidebar-foreground": text,
        "sidebar-primary": result.primary,
        "sidebar-primary-foreground": result["primary-foreground"],
        "sidebar-accent": secondary,
        "sidebar-accent-foreground": text,
        "sidebar-border": border,
        "sidebar-ring": ring,
      });
    }

    return {
      light: mode(
        {
          background: 0.995, backgroundTint: 0.02, card: 1, cardTint: 0, popover: 0.985, secondary: 0.965, muted: 0.96,
          accent: 0.945, code: 0.98, text: 0.16, quiet: 0.54, border: 0.915, ring: 0.62, accentText: 0.35,
          destructive: "#e7000b", destructiveText: "#fafafa",
        },
        // The user's own color, unless it would vanish on the page.
        seed.l > 0.92 ? fromOklch(0.9, seed.c, h) : color.toLowerCase()
      ),
      dark: mode(
        {
          background: 0.15, backgroundTint: 0.1, card: 0.205, cardTint: 0.13, popover: 0.25, secondary: 0.27, muted: 0.265,
          accent: 0.33, code: 0.19, text: 0.975, quiet: 0.72, border: 0.31, ring: 0.55, accentText: 0.92,
          destructive: "#ff6467", destructiveText: "#0a0a0a",
        },
        // A dark color would sink into a dark page; a gray turns near white, as the theme's own does.
        strength ? fromOklch(clamp(seed.l, 0.66, 0.9), seed.c, h) : fromOklch(clamp(1.1 - seed.l, 0.8, 0.92), 0, 0)
      ),
    };
  }

  /** A base color's middle step, to show it by. */
  function toneColor(base) {
    return TONES[base] ? fromOklch(0.555, TONES[base][0], (TONES[base][1] * Math.PI) / 180) : "#737373";
  }

  var api = { palette: palette, contrast: contrast, toneColor: toneColor };
  if (typeof module !== "undefined" && module.exports) {
    module.exports = api;
  } else {
    window.shadcnPalette = api;
  }
})();
