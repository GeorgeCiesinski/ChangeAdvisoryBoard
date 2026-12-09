# Change Advisory Board Website

A Drupal 10 demo of a Change Advisory website, inspired by my work at a post-secondary institution.

**Live site:** https://live-changeadvisory.pantheonsite.io/

## Stack

- [Drupal 10](https://new.drupal.org/)
- [Vite](https://vite.dev/)
- [DDEV](https://ddev.com/) + [OrbStack](https://orbstack.dev/) (or another Docker provider DDEV supports)
- [MariaDB](https://mariadb.com/)
- [Pantheon](https://pantheon.io/) hosting

## Highlights

- Custom Stable 9 `its` theme with Vite HMR for local CSS/JS
- Pantheon CI/CD from GitHub (`develop` → Test, `main` → Live)
- Vitest (theme JS) and PHPUnit (custom modules) tests, plus Prettier/ESLint/PHPCS gates on PRs and deploy
- Outbound update/user notification emails disabled for this demo
- For the purpose of this demo, Anonymous visitors are allowed to view change requests, but cannot create them

## Quick start

**Prerequisites:** [DDEV](https://ddev.com/get-started/) and Docker via OrbStack (or another provider DDEV supports).

From the project root:

```bash
ddev start
ddev composer install
ddev launch
```

The local development site is at https://cab-website.ddev.site (or the HTTP URL shown by `ddev describe` if ports are remapped).

Admin access:

```bash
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
