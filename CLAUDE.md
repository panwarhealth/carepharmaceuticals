# CLAUDE.md — project guide for future Claude sessions

This file teaches future Claude (and any new dev) how to work in this repo without re-learning the context.

## What this is

An **inherited WordPress site** for **carepharmaceuticals.com.au** — the public-facing Care Pharmaceuticals corporate / product site. Forms-driven (Formidable Pro). Sister project to `careconnect_hcp` (the HCP-only LMS) — same client, same hosting, similar but simpler stack.

**It is not:**
- An LMS. No LearnDash, no quizzes, no certificates, no AHPRA gating.
- A membership site. No Restrict Content Pro, no paid tiers.
- A greenfield project — the previous agency built it; we inherited maintenance.

## Production stack

| Component | Version | Source |
|---|---|---|
| WordPress | 6.9.4 | `wp-includes/version.php` on prod |
| PHP | 8.3.x | matches the docker image we run locally |
| MySQL/MariaDB | MariaDB 10.11.14 on prod, MySQL 8.0 locally | dump comes from prod via `mysqldump` |
| Apache | (Plesk-managed) | prod Plesk default |
| Active theme | `wp-spinnr-child` (child of `wp-spinnr`) | `tbstwp_options` → `wp_options` (no `tbst` prefix here) |
| DB table prefix | `wp_` | prod's `wp-config.php` |
| DB name | `carep` | prod's `wp-config.php` |

Versions are pinned in `docker-compose.yml`. Verify after spin-up:

```bash
docker compose exec wordpress php -v
docker compose exec db mysql --version
```

## Active plugin set (third-party, all frozen)

| Plugin | Purpose |
|---|---|
| `formidable` + `formidable-pro` | All site forms (contact, leads, etc.) |
| `secure-custom-fields` | ACF Pro fork — custom field UIs |
| `custom-post-type-ui` | CPT registration |
| `duracelltomi-google-tag-manager` | GTM injection |
| `seo-by-rank-math` | SEO meta + schema |
| `header-footer` | Header/footer scripts |
| `duplicate-page` | Admin convenience |
| `wordpress-importer` | One-shot WXR imports |
| `worker` (ManageWP Worker) | Remote management — **deactivate locally** |
| `wp-mail-logging` | Logs outgoing mail |

We don't own any of these. Don't "modernise" them; deprecation notices from old plugins are noise, not tasks.

## Hard rules (in priority order)

1. **SOLID / KISS / YAGNI are applied BEFORE writing code, not after.** Propose structure, get alignment, then build.
2. **Never commit secrets.** `.env` is gitignored, `.env.example` is the template. SFTP creds, DB passwords — none of them in git, ever.
3. **Never deploy `wp-config.php`, `.htaccess`, WP core, or third-party plugins to prod.** See [`docs/DEPLOY.md`](./docs/DEPLOY.md) for the allow-list and [`.deploy-exclude`](./.deploy-exclude) for the machine-readable deny-list. The repo's `wp-config.php` is **dev-only**; prod's original is untouched.
4. **No prod deploy without asking.** Always confirm with the user before SFTP-ing anything.
5. **Inherited plugins are frozen.** Don't touch core/plugin code unless explicitly asked.

## Directory layout

**Canonical path: `~/projects/carepharmaceuticals` inside WSL2 Ubuntu.** Edit here, run Docker here, commit here. Do NOT work under `/mnt/c` or `/mnt/f` — NTFS bind-mounts are 50× slower than ext4 (15-25s page loads vs <500ms). VS Code connects via the WSL extension (`code .` from WSL terminal).

```
~/projects/carepharmaceuticals/
├── .env                   # gitignored, real local values
├── .env.example           # committed, placeholders + docs
├── .gitignore             # WP-specific, ruthless about what enters git
├── .dockerignore
├── .deploy-exclude        # machine-readable deny-list for prod deploys
├── docker-compose.yml     # 3 services: wordpress, db, wpcli (tools profile)
├── README.md              # quickstart — 60 seconds cold to hot
├── CLAUDE.md              # this file
├── db/
│   ├── init/
│   │   └── 01-seed.sql.gz # gitignored, auto-runs on first db boot
│   └── dumps/             # gitignored, fresh dumps land here
├── docs/
│   └── DEPLOY.md          # manual SFTP allow-list + deny-list for prod
├── infra/                 # placeholder for future Azure staging scripts
└── site/                  # the webroot, bind-mounted into /var/www/html
    ├── wp-config.php      # env-driven, no secrets inline (DEV-ONLY)
    ├── .htaccess          # local copy, prod has its own (don't sync)
    └── wp-content/
        ├── themes/wp-spinnr-child/   # <- our editable code
        ├── themes/wp-spinnr/         # parent, rarely edited
        ├── plugins/                  # all third-party, gitignored
        └── uploads/                  # gitignored, ~171 MB of media
```

## Architecture — why 3 services, not more

Same SRP-driven layout as `careconnect_hcp`:

- `wordpress` — PHP 8.3 + Apache. Bind-mounts `./site` for instant edits.
- `db` — MySQL 8.0. Auto-seeds from `./db/init/*.sql{,.gz}` on first boot (the entrypoint runs once when `db_data` is empty; `docker compose down -v` resets it).
- `wpcli` — run-on-demand via `docker compose run --rm wpcli wp <cmd>` (the `tools` profile keeps it out of `up`).

Deliberately omitted (YAGNI): phpMyAdmin, MailHog, Redis, xdebug, Nginx. Add only if a real need shows up.

## Common operations

### Start / stop

```bash
docker compose up -d         # start
docker compose down          # stop (keeps DB data)
docker compose down -v       # stop + nuke DB (re-runs the seed on next up)
docker compose logs -f wordpress  # tail Apache+PHP logs
```

### WP-CLI

```bash
docker compose run --rm wpcli wp <command>
```

Examples:

```bash
# Reset admin password (LOCAL ONLY)
docker compose run --rm wpcli wp user list --role=administrator
docker compose run --rm wpcli wp user update <id> --user_pass=admin

# Search-replace after changing WORDPRESS_PORT in .env
docker compose run --rm wpcli wp search-replace \
  'http://localhost:8081' 'http://localhost:9000' \
  --all-tables --skip-columns=guid

# Plugin list / toggles
docker compose run --rm wpcli wp plugin list --status=active
docker compose run --rm wpcli wp plugin deactivate worker
docker compose run --rm wpcli wp cache flush
```

### Fresh DB from prod

```bash
SSHPASS='<sftp-password>' sshpass -e ssh -p 9022 \
  -o PreferredAuthentications=password -o PubkeyAuthentication=no \
  rob.carepharmaceuticals.com.au@www4.stratus.ayuda.net.au \
  "mysqldump --no-tablespaces --single-transaction --quick \
     --default-character-set=utf8mb4 -h 127.0.0.1 -P 9306 \
     -u carep -p'<db-password>' carep | gzip" \
  > db/init/01-seed.sql.gz

docker compose down -v && docker compose up -d
docker compose run --rm wpcli wp search-replace \
  'https://carepharmaceuticals.com.au' 'http://localhost:8081' \
  --all-tables --skip-columns=guid
docker compose run --rm wpcli wp plugin deactivate worker
docker compose run --rm wpcli wp cache flush
```

### Push DB backup to Azure Blob

```bash
az storage blob upload --overwrite \
  --account-name stcareconnect --container-name carep-seed-sql \
  --name 01-seed-$(date +%Y-%m-%d).sql.gz \
  --file db/init/01-seed.sql.gz --auth-mode key
```

### Push site-essentials tarball to Azure Blob

See README → "Refreshing site-essentials" for the full `tar czf` recipe.

## Connection details

| | |
|---|---|
| Prod URL | `https://carepharmaceuticals.com.au` |
| SFTP host | `www4.stratus.ayuda.net.au` |
| SFTP port | `9022` |
| SFTP user | `rob.carepharmaceuticals.com.au` |
| Remote webroot | `/var/www/carepharmaceuticals.com.au/httpdocs/` |
| phpMyAdmin | `https://www4.stratus.ayuda.net.au/phpmyadmin/` |
| Local URL | `http://localhost:8081` |

Passwords live in `.env` (local DB) and your password manager (prod SFTP, prod DB). Never commit them.

## Azure Blob (non-git artifacts)

Same storage account as `careconnect_hcp` — `stcareconnect` — but separate containers to avoid mixing client data:

| Container | Holds |
|---|---|
| `carep-backups` | `site-essentials-YYYY-MM-DD.tar.gz` (third-party plugins, vendor dirs, uploads/) |
| `carep-seed-sql` | `01-seed-YYYY-MM-DD.sql.gz` (DB dumps from prod) |

Auth: prefer `--auth-mode key` (auto-pulls account key via ARM token). Login with `az login --scope https://management.core.windows.net//.default` — the storage scope is separate, so use key mode for actual blob ops.

## Known gotchas

- **A fresh WSL clone needs two git-config tweaks** (per-clone, not global) or you'll see hundreds of phantom "modified" files:
  - `git config core.fileMode false` — Docker containers and chmod alter exec bits; git should ignore on this repo.
  - `git config core.autocrlf input` — file copies from `/mnt/f/` carry CRLF; this converts to LF on write-to-index.
- **Fresh `git clone` is NOT a runnable site.** Third-party plugins, uploads, and the DB seed are all gitignored. Restore via the Azure Blob recipe in README.
- **ManageWP Worker plugin** connects to `managewp.com` and is deactivated locally — don't reactivate without a reason.
- **Salts in prod's `wp-config.php` are real prod values.** When pulling a fresh `wp-config.php` for reference, never commit it — strip salts and DB creds first, or just use this repo's env-driven version.
- **Local debug display is OFF by default** (`WORDPRESS_DEBUG_DISPLAY=0` in `.env.example`). Notices still log to `wp-content/debug.log`. Flip the env var to `1` if you actively want to see them in the browser, but expect a wall of WP 6.9.x deprecation warnings from older plugins.
- **MariaDB → MySQL dump compatibility.** Prod is MariaDB 10.11; local is MySQL 8.0. The dumps generally work, but if you see syntax errors on import it's likely a MariaDB-specific construct in the dump — open it and remove or rewrite.
- **Port 8081 by default** to avoid colliding with `careconnect_hcp` on 8080. If you only run one, either is fine.

## Site notables

- **Forms:** Formidable Pro is the workhorse. Form submissions stored in `wp_frm_items` + `wp_frm_item_metas`.
- **Custom fields:** Secure Custom Fields (ACF Pro fork) drives custom UIs on posts/pages/CPTs.
- **Custom post types:** Defined via the CPT UI plugin (DB-stored, not code) — check `wp_options.cptui_post_types`.
- **SEO:** Rank Math owns the metadata, schema, and sitemap. Don't fight it.
- **Tracking:** Google Tag Manager via the duracelltomi plugin — container ID lives in plugin settings.

## Memory

Persistent context for this project will accumulate at `~/.claude/projects/-home-doobz-projects-carepharmaceuticals/memory/` once a Claude session is opened in this repo.

Update memory when you learn:
- Stack version changes (PHP, MySQL, WP, key plugins)
- New custom plugin added (and added to allow-list)
- New external integration / API the site depends on
- Recurring deployment gotchas
