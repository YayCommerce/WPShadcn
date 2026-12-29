/**
 * Writes styles/*.json: one style variation for each color of Site Color.
 * Run after changing the palette or the list: node tools/make-style-variations.js
 *
 * A variation holds what Site Color stores for the same choice, so the two
 * agree: a variation can be changed further there, and dark mode follows too.
 */
const fs = require("fs");
const path = require("path");
const root = path.join(__dirname, "..");

global.window = { shadcnPalette: require(root + "/inc/SiteColor/palette.js") };
global.wp = { i18n: { __: (text) => text } };
require(root + "/inc/SiteColor/settings.js");

const theme = JSON.parse(fs.readFileSync(root + "/theme.json", "utf8"));
const colors = theme.settings.color.palette;
for (const item of window.shadcnSiteColor.COLORS) {
  const made = window.shadcnSiteColor.choose({}, colors, item.color, "tinted");
  const variation = {
    $schema: theme.$schema,
    version: theme.version,
    title: item.name,
    settings: { color: { palette: made.color.palette.theme }, custom: made.custom },
  };
  fs.writeFileSync(root + "/styles/" + item.name.toLowerCase() + ".json", JSON.stringify(variation, null, "\t") + "\n");
}
