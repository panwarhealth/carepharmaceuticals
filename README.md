# carepharmaceuticals

Local dev environment for **carepharmaceuticals.com.au** — the public-facing Care Pharmaceuticals corporate / product site (WordPress + Formidable forms).

## Quickstart

A fresh `git clone` gives you the **code we own** (themes, docker config). It does **not** give you a runnable site — third-party plugins, bundled `vendor/` dirs, and uploaded media are not tracked in git and must be pulled from Azure Blob.

### Prereqs

- Docker Desktop with the WSL2 backend
- Repo cloned into WSL (e.g. `~/projects/carepharmaceuticals`), **NOT** under `/mnt/c` or `/mnt/f` — the NTFS bind-mount is 50× slower
- Azure CLI, logged in:
  ```bash
  az login --scope https://management.core.windows.net//.default
  ```

### One-time: pull non-git artifacts from Blob

```bash
# DB seed — runs automatically on first `docker compose up`
az storage blob download \
  --account-name stcareconnect --container-name carep-seed-sql \
  --name 01-seed-latest.sql.gz \
  --file db/init/01-seed.sql.gz --auth-mode key

# Site essentials: third-party plugins, bundled vendor/ dirs, uploads/
az storage blob download \
  --account-name stcareconnect --container-name carep-backups \
  --name site-essentials-latest.tar.gz \
  --file /tmp/site-essentials.tar.gz --auth-mode key
tar xzf /tmp/site-essentials.tar.gz   # extracts into ./site/
```

The tarball excludes WP core, default themes, and bundled plugins (akismet, hello-dolly) — the WordPress Docker image populates those on first boot.

### Boot

```bash
cp .env.example .env          # already populated with sane dev defaults; edit if needed

docker compose up -d          # WP image fills in core (wp-admin/, wp-includes/, ...) on first run

# First-time only: rewrite URLs to localhost and deactivate dev-unfriendly plugins
docker compose run --rm wpcli wp search-replace \
  'https://carepharmaceuticals.com.au' 'http://localhost:8081' \
  --all-tables --skip-columns=guid

docker compose run --rm wpcli wp plugin deactivate worker
docker compose run --rm wpcli wp cache flush
```

Open http://localhost:8081.

### Refreshing `site-essentials` and DB

When third-party plugins are updated on prod, or uploads grow meaningfully, refresh both blobs.

**Fresh DB dump:**

```bash
SSHPASS='<sftp-password>' sshpass -e ssh -p 9022 \
  -o PreferredAuthentications=password -o PubkeyAuthentication=no \
  rob.carepharmaceuticals.com.au@www4.stratus.ayuda.net.au \
  "mysqldump --no-tablespaces --single-transaction --quick --default-character-set=utf8mb4 \
     -h 127.0.0.1 -P 9306 -u carep -p'<db-password>' carep | gzip" \
  > db/init/01-seed-$(date +%Y-%m-%d).sql.gz

az storage blob upload \
  --account-name stcareconnect --container-name carep-seed-sql \
  --name 01-seed-$(date +%Y-%m-%d).sql.gz \
  --file db/init/01-seed-$(date +%Y-%m-%d).sql.gz --auth-mode key
# Optionally also overwrite the "latest" alias:
az storage blob upload --overwrite \
  --account-name stcareconnect --container-name carep-seed-sql \
  --name 01-seed-latest.sql.gz \
  --file db/init/01-seed-$(date +%Y-%m-%d).sql.gz --auth-mode key
```

**Fresh site-essentials tarball:** SFTP a fresh `wp-content/` from prod into `site/wp-content/` first, then:

```bash
tar czf site-essentials-$(date +%Y-%m-%d).tar.gz \
  --exclude='site/wp-admin' --exclude='site/wp-includes' \
  --exclude='site/wp-*.php' --exclude='site/xmlrpc.php' \
  --exclude='site/index.php' --exclude='site/readme.html' \
  --exclude='site/license.txt' --exclude='site/robots.txt' \
  --exclude='site/wp-content/themes/twentytwenty*' \
  --exclude='site/wp-content/plugins/akismet' \
  --exclude='site/wp-content/plugins/hello.php' \
  --exclude='site/wp-content/languages' \
  --exclude='site/wp-content/cache' --exclude='site/wp-content/upgrade' \
  --exclude='site/wp-content/debug.log' --exclude='site/wp-content/error_log' \
  --exclude='*.bak' --exclude='*.bk' --exclude='*-bk' --exclude='*.orig' --exclude='*~' \
  site/

az storage blob upload \
  --account-name stcareconnect --container-name carep-backups \
  --name site-essentials-$(date +%Y-%m-%d).tar.gz \
  --file site-essentials-$(date +%Y-%m-%d).tar.gz --auth-mode key
```

## Admin login

Reset an admin password for local use:

```bash
docker compose run --rm wpcli wp user list --role=administrator
docker compose run --rm wpcli wp user update <id> --user_pass=admin
```

## Everything else

- [`CLAUDE.md`](./CLAUDE.md) — stack details, hard rules, directory layout, common operations.
- [`docs/DEPLOY.md`](./docs/DEPLOY.md) — **read before pushing anything to prod.**
- [`.deploy-exclude`](./.deploy-exclude) — machine-readable list of paths that must never reach prod.
