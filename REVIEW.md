# Review rules for Yay plugins

Review this branch's diff only. A problem that already exists on the base branch is out of scope unless the diff makes it reachable or worse. Every finding names `path:line` and the concrete input or state that goes wrong; a hunch without a failing case is a question, not a finding. Lint and WPCS style belong to the linters.

## Severity
- **blocker**: a security hole, or merchant or customer data lost or corrupted. Fixed before the PR.
- **bug**: wrong behaviour a merchant or shopper would hit.
- **risk**: correct today, but likely to break (a missing guard on a value that is usually set).

## Security
- Every request handler (admin-post, AJAX, REST, form submit, query var) checks a nonce **and** a capability that fits the action. REST routes have a real `permission_callback`.
- Input is sanitized on the way in (`sanitize_*`, `absint`, `wc_clean`), output escaped on the way out (`esc_html`, `esc_attr`, `esc_url`, `wp_kses_post`).
- SQL with variables goes through `$wpdb->prepare`. No `unserialize` of user input, no file paths built from user input, no secrets in output or logs.

## WooCommerce and WordPress compatibility
- Order data goes through WooCommerce CRUD (`wc_get_order`, `$order->get_meta`), never post meta or `WP_Query` on `shop_order` (HPOS).
- Checkout changes cover the block checkout as well as the classic one, or say they don't.
- Nothing needs a PHP version above `requires.php` in `.yay/config.json`. Hooks and functions used exist in the supported WordPress and WooCommerce versions.

## Editions (Lite / Pro)
- Pro-only code, settings or strings can't load or show in Lite (follow the repo's markers, e.g. `@premium-start`, or its directories).
- Lite doesn't fatal when Pro classes are missing.

## Data
- A new option, meta key or table has a default and works for sites upgrading from the last release. Renamed keys are migrated.
- Uninstall and deactivation behave as before. Nothing deletes merchant data without asking.

## Reuse, dead code, comments
- New code that re-implements an existing helper: name the helper to call (`path:line`). Check `docs/knowledge/helpers.md` and `yayh code find <verb> <noun>`.
- A new function, option, filter or parameter that nothing uses (a test alone is not a caller): delete it. Hook callbacks named in strings and methods WordPress or WooCommerce call by name are used.
- Flag comments that were added, grown or reworded without the code changing, that say what the code plainly does, that explain another file, or that record history (plan or ticket ids). WPCS docblocks, `/* translators: */` and `phpcs:ignore` with a reason are correct.
