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

The deploy workflow declares GitHub Environments `dev`, `test`, and `live` (each with the Pantheon URL above). They appear under the repository **Deployments** / **Environments** pages: pushes to `develop` update **dev** and **test**; pushes to `main` also update **live**.

## Content import

After the first successful code deploy to Dev (Integrated Composer build must be green), import local DB and files once.

The easiest method for a one-time local dump is to use the Pantheon Dashboard to upload your database and files backups:

```bash
ddev start
ddev export-db --file=/tmp/its.sql.gz
# Archive contents of files/ (not a nested files/ folder). COPYFILE_DISABLE skips macOS ._ junk.
COPYFILE_DISABLE=1 tar -C web/sites/default/files -czf /tmp/its-files.tar.gz .
```

Once the backups have been generated, you can go to the Pantheon portal for your site and upload the database and files manually. In my experience, this works better than Terminus commands. Finally, you can clone the files & database to the Pantheon **test** and **live** environment. 
