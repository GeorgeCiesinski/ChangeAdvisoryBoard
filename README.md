# Change Advisory Board Website

A Drupal 10 sandbox backup of the Change Advisory Board (CAB) site, set up for local DDEV development and Pantheon deployment.

**Live site:** *(set after your Pantheon sandbox exists)*

## Stack

- [Drupal 10](https://new.drupal.org/)
- [Vite](https://vite.dev/)
- [DDEV](https://ddev.com/) + [OrbStack](https://orbstack.dev/) (or another Docker provider DDEV supports)
- [MariaDB](https://mariadb.com/)
- [Pantheon](https://pantheon.io/) hosting

## Highlights

- Custom Stable 9 `its` theme with Vite HMR for local CSS/JS
- Pantheon CI/CD from GitHub (`develop` → Test, `main` → Live)
- Vitest unit tests and Prettier/ESLint gates on PRs and deploy
- Outbound update/user notification emails disabled for this sandbox
- Workplace SSO removed; users and change-request details anonymized for public demo
- Anonymous visitors can view the dashboard and change requests (cannot create)

## Quick start

**Prerequisites:** [DDEV](https://ddev.com/get-started/) and Docker via OrbStack (or another provider DDEV supports).

From the project root:

```bash
ddev start
ddev composer install
ddev launch
```

The site is at https://cab-website.ddev.site (or the HTTP URL shown by `ddev describe` if ports are remapped).

Admin access (passwords are randomized; not `demo`):

```bash
# One-time login link (preferred)
ddev drush uli
```

Stop:

```bash
ddev stop
```

Theme build, Vite HMR, and related workflows: [Local development](docs/LOCAL-DEVELOPMENT.md).

## Docs

- [Local development](docs/LOCAL-DEVELOPMENT.md) — DDEV theme build, Vite HMR
- [Theme](docs/THEME.md) — SCSS/JS layout, breakpoints
- [Pantheon](docs/PANTHEON.md) — environments, CI/CD, content import
- [Backups](docs/BACKUP.md) — database and files backup steps
- [Anonymization](docs/ANONYMIZATION.md) — SSO removal, demo users, scrubbed change requests
