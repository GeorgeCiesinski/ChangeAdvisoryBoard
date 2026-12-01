# ITS Theme

Drupal 10 frontend theme for the Change Advisory Board site (Stable 9 starterkit base).

## Local commands

From the project root (or with `--prefix web/themes/its`):

```bash
npm install --prefix web/themes/its
npm run dev --prefix web/themes/its      # Vite HMR
npm run build --prefix web/themes/its    # production assets into dist/
npm run test --prefix web/themes/its
npm run lint --prefix web/themes/its
npm run format --prefix web/themes/its
```

Root `package.json` proxies the same scripts (`npm run build`, `npm run validate`, etc.).

## Layout

- `src/scss/` — Sass source (Vite entry: `src/scss/global.scss`)
- `src/js/` — Drupal behaviors
- `dist/` — built CSS/JS (committed for Pantheon deploys without a Node build step if desired)
- `overrides/` — CSS overrides for core/contrib libraries
- `templates/` — Twig overrides

See [docs/THEME.md](../../../docs/THEME.md) and [docs/LOCAL-DEVELOPMENT.md](../../../docs/LOCAL-DEVELOPMENT.md).
