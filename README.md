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

## Standalone web app (no WordPress)

`web/` is the same app as a plain website that works in any browser on
phones, tablets and computers. It is built from the plugin, so the plugin
stays the one place to make changes:

- `npm run build` regenerates `web/` from `mmpt-macros/` (run it after any plugin change; a test fails if you forget).
- `npm start` serves it at http://localhost:8080. You can also just open `web/index.html` in a browser.
- `web/index.html` is the Molly Mangan PT version, `web/lifetime.html` the Life Time version, `web/chef.html` the chef version.

What's different from the WordPress version:

- No login. Macros and the meal plan are saved in the browser on that device (`localStorage`), not to an account.
- On screens 1024px and wider the tabs move to a sidebar and recipes show in 3 to 4 columns. Phones keep the bottom tab bar.
- It can be installed to a phone's home screen and opens offline once loaded, when served over https (`manifest.webmanifest`, `sw.js`). Recipe photos still need a connection.

The files that only the web version uses live in `web-src/`, and `scripts/build-web.js` puts everything together. `app.js` and `app-chef.js` are copied unchanged.
