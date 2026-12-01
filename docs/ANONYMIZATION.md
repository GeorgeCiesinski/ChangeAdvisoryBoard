# Anonymization

This sandbox has workplace SSO removed and personal/operational details scrubbed for public demo use.

## What was changed

- **SSO removed:** `samlauth`, `samlauth_user_fields`, `samlauth_user_roles`, `externalauth`, and `r4032login` are uninstalled and removed from Composer. SP certs under `saml_cert/` were deleted and that path is gitignored.
- **Local login:** Drupal `/user/login` works. Account menu shows My account / Log out.
- **Users:** Fighting Baseball–style usernames and display names (e.g. `bobson.dugnutt` / Bobson Dugnutt); emails at `@example.com`; SAML `authmap` rows cleared; **unique random passwords** on every account so the public site cannot be logged into with a shared guessable secret. uid 1 stays `admin`.
- **Person taxonomies:** requesters, owners, emergency contacts, advisors, contributors, and delegates use the same name style (e.g. Bobson Dugnutt, Sleve McDichael, Todd Bonzalez).
- **Change requests:** realistic IT titles (e.g. “Upgrade Identity Gateway to 4.2.1”), `CR-{nid}` request IDs, and short real-sounding release/backout copy. Status, urgency, outcomes, votes, and dates are kept so charts still work.
- **Anonymous access:** can view the dashboard, charts, and all change requests. Cannot create change requests (`/node/add/change_request` returns 403).
- **Theme / branding:** frontend theme machine name is `its`. Custom module packages are labeled `ITS`. Guide pages no longer mention workplace SSO. Node revision history and `users.init` were scrubbed of workplace domains, phones, and brand strings. Favicon uses the theme default.
- **Backups:** Pre-anonymize SQL under `backups/` is gitignored and may still contain original PII if retained locally.

## Operator login

Passwords are **not** published. Re-running `anonymize_users.php` prints a one-time admin password to the console; non-admin passwords are randomized and not printed.

For day-to-day local/admin access prefer a one-time link:

```bash
ddev drush uli
```

| Username | Notes |
| -------- | ----- |
| `admin` | uid 1; password set by anonymize script (printed once) or reset via `drush uli` / `drush upwd` |
| FB-style usernames | Display/attribution only; not intended for public login |

## Re-run after a fresh DB import

From the project root with DDEV running:

```bash
ddev drush php:script scripts/anonymize_users.php
ddev drush php:script scripts/anonymize_terms.php
ddev drush php:script scripts/anonymize_change_requests.php
ddev drush cr
```

Name and copy helpers live in `scripts/fighting_baseball_names.php` and `scripts/change_request_templates.php`.

SSO uninstall and anonymous view permissions are in exported config (`config/sync/`). After importing a pre-SSO database dump, also run `ddev drush cim -y` (or re-uninstall modules) before relying on public access.
