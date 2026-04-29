# Deploying changes to production

> **Prod deploy is manual SFTP today.** No GitHub Actions, no CI/CD — just WinSCP/FileZilla (or `sftp` from the WSL terminal) and a disciplined allow-list.

## The one hard rule

**Only deploy files whose changes originated in this repo.**

If you didn't edit it, don't push it. WordPress core, third-party plugins, and the prod `wp-config.php` have been live for years — leave them alone.

The deny-list is codified in [`.deploy-exclude`](../.deploy-exclude) at the repo root.

## Allow-list: push ONLY these paths

| Path in repo | Path on prod | When |
|---|---|---|
| `site/wp-content/themes/wp-spinnr-child/` | `httpdocs/wp-content/themes/wp-spinnr-child/` | Every theme change |
| `site/wp-content/themes/wp-spinnr/` | `httpdocs/wp-content/themes/wp-spinnr/` | Only if the parent theme was edited (rare — prefer child) |

When we eventually build a custom plugin (e.g. `cp-custom-*`), add a row above and a corresponding `!site/wp-content/plugins/<name>/**` line to `.deploy-exclude`.

## Deny-list: these NEVER get pushed

- `site/wp-config.php` — prod has its own with real DB creds. Overwriting will break the site instantly.
- `site/.htaccess` — prod's may have Plesk-added rules that aren't in the repo.
- `site/wp-admin/`, `site/wp-includes/`, `site/index.php`, `site/wp-*.php`, `site/xmlrpc.php`, `site/readme.html`, `site/license.txt` — WordPress core. Let prod auto-update.
- `site/wp-content/plugins/*` — third-party plugins are frozen on prod.
- `site/wp-content/uploads/`, `site/wp-content/cache/`, `site/wp-content/upgrade/` — runtime data.
- Anything under `.git/`, `.env`, `docs/`, `db/`, `docker-compose.yml`, `.gitignore`, `.dockerignore` — tooling, never belongs in the webroot.

## Connection

| | |
|---|---|
| Host | `www4.stratus.ayuda.net.au` |
| Port | `9022` |
| Username | `rob.carepharmaceuticals.com.au` |
| Remote root | `/var/www/carepharmaceuticals.com.au/httpdocs/` |

## SFTP from WSL

Quickest way for a single-file deploy:

```bash
sftp -P 9022 rob.carepharmaceuticals.com.au@www4.stratus.ayuda.net.au
> put site/wp-content/themes/wp-spinnr-child/style.css \
      httpdocs/wp-content/themes/wp-spinnr-child/style.css
```

For larger drops, use WinSCP/FileZilla configured with paired local/remote roots so you can't accidentally drag into the wrong remote dir.

## Before you hit "upload"

Mental checklist:

- [ ] My diff only touches files in the allow-list above?
- [ ] I've tested this locally and it works?
- [ ] The prod site is currently healthy (check the homepage before deploy so you know your change is the cause if something breaks)?
- [ ] I have a rollback plan? (For SFTP: pull the file you're about to overwrite to a `/tmp/` backup first, or push the previous version from git.)

## Pull-before-push backup pattern

```bash
BACKUP=/tmp/cp-deploy-$(date +%Y%m%d-%H%M)
mkdir -p "$BACKUP"
sftp -P 9022 rob.carepharmaceuticals.com.au@www4.stratus.ayuda.net.au <<EOF
get httpdocs/wp-content/themes/wp-spinnr-child/style.css $BACKUP/style.css
EOF
# inspect $BACKUP/style.css matches your local pre-edit baseline, then push.
```

## Staging

No staging environment for this site yet. If you need one, spin up an Azure App Service mirroring the HCP staging pattern — see `careconnect_hcp/docs/AZURE_STAGING.md` for the recipe.

## When this process outgrows itself

Move to GitHub Actions with `SamKirkland/FTP-Deploy-Action` once any of these is true: more than one person deploying, deploys multiple times per week, multiple environments.
