# Local development

Day-to-day setup for the custom theme (`web/themes/its`), a Stable 9 subtheme. CSS and JavaScript are built with [Vite](https://vitejs.dev). Run these from the project root with [DDEV](https://ddev.com/) running.

For first-time site start, see the [README quick start](../README.md#quick-start). Theme layout and breakpoints are in [THEME.md](THEME.md).

## Theme build

After SCSS/JS changes, run `build` if you are not using `dev`.

- `ddev npm --prefix web/themes/its ci` — install theme Node dependencies
- `ddev npm run build` — production build to `web/themes/its/dist/` (and calendar/fieldgroup overrides)
- `ddev npm run dev` — Vite HMR server (port 5173)

### Quality scripts

Theme JS (`web/themes/its`):

- `npm run test:js` — Vitest unit tests
- `npm run format` / `format:fix` — Prettier check / write
- `npm run lint` / `lint:fix` — ESLint check / fix
- `npm run check` / `check:fix` — format + lint

Custom PHP (`web/modules/custom`; needs `composer install`):

- `npm run test:php` or `composer test:php` — PHPUnit unit + kernel tests
- `npm run lint:php` / `lint:php:fix` — PHPCS Drupal standards

Combined:

- `npm test` — JS then PHP tests
- `npm run validate` — theme check + JS/PHP tests + PHPCS (same gate as Pantheon deploy)

## Vite HMR

1. With DDEV running: `ddev npm run dev` (leave it running)
2. Once: `ddev drush cr` so Drupal switches from `dist/` to the Vite server
3. Open https://cab-website.ddev.site and hard-refresh if needed.

Confirm HMR in DevTools: asset URLs should point at `https://cab-website.ddev.site:5173/…`, not `dist/assets/…`.

Run `ddev drush cr` again after stopping or restarting Vite.

`web/sites/default/settings.local.php` should include:

```php
$settings['vite'] = [
  'devServerUrl' => ($_ENV['DDEV_PRIMARY_URL'] ?? 'https://cab-website.ddev.site') . ':5173',
];
```

Keep CSS/JS aggregation off locally so HMR stays easy to debug. When Vite is not running, Drupal uses `dist/.vite/manifest.json`. Twig, PHP, and CMS content still use Drupal’s usual cache workflow.
