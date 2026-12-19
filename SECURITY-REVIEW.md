# Security Review

## Summary

This review identified authentication, password-reset, profile-persistence, and
WordPress integration issues in the MMPT Macros plugin. The identified fixes
were implemented and pushed to the `main` branch.

## Findings and fixes

| Severity | Area | Resolution |
|----------|------|------------|
| High | Turnstile verification could fail open | Verification now requires both the site and secret keys and fails closed. |
| High | Login bypassed WordPress authentication | Login now uses `wp_signon()` and WordPress authentication hooks. |
| High | Registration bypassed WordPress registration policy | Registration now checks `users_can_register` and uses `register_new_user()`. |
| Medium | Password reset used custom weak-link handling | Password reset now uses `get_password_reset_key()`, `check_password_reset_key()`, and `reset_password()`. |
| Medium | Reset URLs trusted a client-supplied URL | Reset URLs now validate HTTPS and the same WordPress host; otherwise they use the configured app path. |
| Medium | Profile saves failed without visible feedback | JavaScript now reports failed profile writes and no longer updates the local saved state on failure. |
| Medium | Activation forced public registration on | Activation no longer changes `users_can_register`. |
| Medium | Profile database writes were unchecked | Profile endpoints now return HTTP 500 for write failures. |
| High | Chef and main apps shared the wrong profile key | Chef saves now use the separate `mmpt_chef_profile` metadata and `/profile/chef` REST route. |
| High | REST URLs assumed WordPress was at the domain root | JavaScript now uses the REST URL exposed by `rest_url()`. |

## Validation

- PHP syntax checks passed for all plugin PHP files.
- JavaScript syntax checks passed for both app bundles.
- Git whitespace checks passed.
- The plugin changes were reviewed for WordPress authentication and reset flows.

## Follow-up review (Claude)

- wp-login.php no longer locks every user, including admins, out when the
  Turnstile keys are missing. It falls back to stock WordPress there; the app's
  own login, sign-up and forgot-password endpoints still fail closed.
- Password reset now runs the `validate_password_reset` hook (password-policy
  plugins) and no longer logs the user in automatically, so 2FA applies. The app
  shows the login screen with a "password updated" message instead.
- Meal-plan saves now warn once when they fail, like macro and settings saves.
- WordPress error text from sign-up and reset is shown without `<strong>Error:</strong>` markup.
- Before deploying: add the Turnstile site and secret keys (or app login,
  sign-up and reset requests are refused), and turn on Settings > General >
  "Anyone can register" if the app should allow sign-ups.
