# Pantheon hosting

This project deploys to Pantheon. Environment URLs:

| Environment | URL |
| --- | --- |
| Dev  | https://dev-changeadvisory.pantheonsite.io/  |
| Test | https://test-changeadvisory.pantheonsite.io/ |
| Live | https://live-changeadvisory.pantheonsite.io/ |

## CI / branch flow

CI/CD runs quality checks and deploys code to Pantheon **Dev**, **Test**, and **Live**.

- PRs into `develop` run [`.github/workflows/ci.yml`](../.github/workflows/ci.yml) (format, lint, test, then theme build).
- PRs into `main` must come from `develop` ([`.github/workflows/main-source-gate.yml`](../.github/workflows/main-source-gate.yml)).
- Pushes to `develop` or `main` run [`.github/workflows/deploy-pantheon.yml`](../.github/workflows/deploy-pantheon.yml):

| GitHub branch | Pantheon |
| ------------- | -------- |
| `develop`     | Push → Pantheon **Dev**, then promote **Dev** → **Test** |
| `main`        | Push → Pantheon **Dev**, promote **Dev** → **Test**, then **Test** → **Live** |

Deploy uses GitHub repository secrets `PANTHEON_MACHINE_TOKEN` and `PANTHEON_SSH_KEY`, and variable `PANTHEON_SITE` set to `changeadvisory`. Pantheon machine tokens (PATs) expire after 90 days.

## Import database and files

Export from local DDEV, then upload via the Pantheon Dashboard (more reliable than Terminus for a full import). Integrated Composer on Dev should be green before importing.

```bash
ddev start
ddev export-db --file=/tmp/cab.sql.gz
# Archive contents of files/ (not a nested files/ folder). COPYFILE_DISABLE skips macOS ._ junk.
COPYFILE_DISABLE=1 tar -C web/sites/default/files -czf /tmp/cab-files.tar.gz .
```

In the Pantheon Dashboard for this site, upload the database and files archives to **Dev**, then clone database and files to **Test** and **Live**.
