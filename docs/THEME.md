# Theme

The custom theme lives at `web/themes/its` (Stable 9 subtheme). For Vite build and HMR, see [LOCAL-DEVELOPMENT.md](LOCAL-DEVELOPMENT.md).

## Layout

```
web/themes/its/
  src/scss/global.scss     sitewide styles (Vite entry)
  src/scss/abstracts/      variables, colors, breakpoints
  src/scss/base/           base and typography
  src/scss/components/     partials and component libraries
  src/scss/layout/         page chrome and views layout
  src/js/global.js         sitewide behaviors entry
  src/js/behaviors/        Drupal.behaviors (+ *.test.js Vitest specs)
  src/js/test/setup.js     Vitest Drupal/jQuery/once globals
  dist/                    production build (committed)
  overrides/               calendar_view and fieldgroup replacements
```

Behavior files use Drupal-style `@file` headers and `@type {Drupal~behavior}` JSDoc. Run `npm run test:js` from the project root after JS changes.


## Breakpoints

Defined in `its.breakpoints.yml` (Responsive Image) and `src/scss/abstracts/_breakpoints.scss` (theme Sass). The SCSS map used by `@include breakpoint(...)` is:

| Key | Query | Approx. |
| --- | --- | --- |
| `sm` | `min-width: 48rem` | 768px |
| `md` | `min-width: 61rem` | 976px |
| `lg` | `min-width: 75rem` | 1200px |
| `xl` | `min-width: 120rem` | 1920px |
| `xxl` | `min-width: 160rem` | 2560px |

`its.breakpoints.yml` also defines `xs` through `xxl` with slightly different rem values for Responsive Image. Styles are mobile-first: base rules are for small viewports, then `@include breakpoint(sm)` / `md` / etc. for larger ones.
