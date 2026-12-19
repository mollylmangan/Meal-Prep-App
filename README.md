# Meal Prep App

Meal preparation planning app for WordPress.

## Plugin

The `mmpt-macros/` directory is an installable WordPress plugin. Upload that
directory to `wp-content/plugins/` on a WordPress site, then activate
**MMPT Macros App** in the WordPress admin.

In **Settings > MMPT Macros**, configure the Cloudflare Turnstile site and
secret keys used by the sign-in and registration flows.

## Tests

`tests/macros.test.js` locks the macro formulas in `mmpt-macros/assets/app.js`
(Mifflin-St Jeor BMR, TDEE, the goal offset, the 23/50/27 default split, and
4/4/9 kcal per gram). The formulas must not change, so these tests must keep
passing. Run them with `npm test` (Node 18 or newer, nothing to install).
