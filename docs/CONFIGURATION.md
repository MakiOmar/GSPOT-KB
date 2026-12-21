# Games Spot KB — Configuration

## Production (VPS)

- Host: `https://kb.gamesspoteg.com` (Traefik on the spot-staging compose stack)
- Agent: `https://kb.gamesspoteg.com/agent`
- Admin: `https://kb.gamesspoteg.com/admin`
- Deploy: git push `MakiOmar/GSPOT-KB` → on the VPS `git -C /opt/spot-staging/kb pull` then rebuild the `kb` service (see POS skill `pos-deploy` / `docs/public-site/VPS_PULL_AND_REBUILD.md`)
- Compose env: `KB_DOMAIN`, `KB_DB_NAME` in `/opt/spot-staging/.env`; app env via `scripts/configure-kb-env.sh`

## Local WAMP

- Path: `d:\wamp64\www\gamesspot-kb`
- URL: `http://localhost:8080/gamesspot-kb/public` (must match `APP_URL` and `ASSET_URL`)
- Agent panel: `http://localhost:8080/gamesspot-kb/public/agent`
- Admin panel: `http://localhost:8080/gamesspot-kb/public/admin`
- Database: MySQL `gamesspot_kb`

Apache listens on **8080** because IIS already owns port 80. Opening `http://localhost/gamesspot-kb/public` (no port) hits IIS and returns an empty 404, so stylesheets never load.

### Unstyled panel or login silent reload

Filament CSS and Livewire JS must be requested on the same origin as the page (subdirectory **and** port). If the login page is plain black with default browser controls, the stylesheet URL is wrong — usually port 80 while the page was served on 8080.

```env
APP_URL=http://localhost:8080/gamesspot-kb/public
ASSET_URL=http://localhost:8080/gamesspot-kb/public
```

On a real HTTP request under `/gamesspot-kb/public`, `AppServiceProvider` sets the URL root from the browser host, port, and base path. `SameOriginUrls` then rewrites stylesheet, script, and Livewire URLs to root-relative paths (`/gamesspot-kb/public/...`) so Firefox does not treat them as another site, and it accepts a doubled `/gamesspot-kb/public/gamesspot-kb/public/...` Livewire update path. Hard-refresh (Ctrl+F5) after changing these.

Custom panel pages use Tailwind classes that are not in Filament’s prebuilt stylesheet. Compile them once (and after editing those Blade files):

```bash
npm install
npm run build
```

The built file is `resources/css/filament/theme.css`, registered with `viteTheme()` on both panels.

| Panel | Allowed accounts |
|-------|------------------|
| `/agent` | agent, leader, manager, admin |
| `/admin` | leader, manager, admin (**not** agent) |

## User guide (`/guide`)

An Arabic RTL guide with screenshots is served at `/guide` (route `guide.show`). It requires login and allows the same accounts as the agent panel (agent, team_leader, manager, admin); guests are redirected to the agent login. Both panels show a «دليل الاستخدام» sidebar link. The guide needs no env keys; its styles are built by `npm run build` (`resources/css/guide.css`). Editing pages and screenshots: [GUIDE_MAINTENANCE.md](GUIDE_MAINTENANCE.md).

## Environment keys

| Key | Purpose |
|-----|---------|
| `POS_BASE_URL` | Public POS URL used for the ticket link after a KB escalation is created |
| `POS_API_BASE` | Server-side POS URL for `/api/kb/v1/*`. VPS Docker: `http://pos:8080`. Local WAMP on this PC: `http://localhost:8080/posgamesspoteg/public` |
| `POS_API_CALLER_SECRET` | Same value as POS `KB_API_CALLER_SECRET`. Sent as `X-KB-Caller`. Empty hides «تصعيد CRM» |
| `ACCOUNTS_BASE_URL` | Base URL for Accounts deep links |
| `KB_MACHINE_API_TOKEN` | Bearer token for machine API (`/api/v1/*`) |
| `KB_AI_ENABLED` | Toggle OpenAI assistant (`true`/`false`) |
| `OPENAI_API_KEY` | OpenAI secret (required for `/agent/ai-assistant` and `POST /api/v1/ask`) |
| `OPENAI_BASE_URL` | Default `https://api.openai.com/v1` |
| `OPENAI_MODEL` | Default `gpt-4o-mini` |
| `OPENAI_TIMEOUT` | HTTP timeout seconds |
| `OPENAI_MAX_TOKENS` | Completion cap |
| `OPENAI_TEMPERATURE` | Default `0.2` |
| `KB_AI_RETRIEVE_LIMIT` | Max articles injected into the prompt |
| `APP_LOCALE` | UI locale (locked to `ar`) |

AI assistant details: [AI_ASSISTANT.md](AI_ASSISTANT.md).

Copy `.env.example` to `.env` and run:

```bash
composer install
php artisan key:generate
php artisan migrate --seed
```

## Seed users (password: `password`)

| Email | Role |
|-------|------|
| admin@gamesspot.local | admin |
| manager@gamesspot.local | manager |
| leader@gamesspot.local | team_leader |
| agent@gamesspot.local | agent |

Admin panel → **النظام → المستخدمون** (admin role only): create/edit users, assign one of those four roles, reset password, and approve or reject self-registrations. See guide page `admin-users`.

Agents can self-register at `/agent/register`. New accounts stay `approval_status=pending` (no panel access) until an admin clicks **قبول** on Users, which assigns the `agent` role.

## Article content format

Article text (`description`, `symptoms`, `steps[].body`) is stored as Markdown and rendered on the agent article page with `App\Support\KbMarkdown` (raw HTML is escaped). Fields:

| Field | Shown as |
|-------|----------|
| `approved_reply` | Top card with copy button; bold uses WhatsApp `*text*` |
| `description` | «التفاصيل» overview |
| `steps` | Numbered step cards (one per case or step) |
| `internal_notes` | Staff-only grey note, never in `customerSafePayload()` or the API |

The first import (ChatGPT share) stored a raw chat blob in `description` and one step. Clean it once with:

```bash
php artisan kb:normalize-content --dry-run   # report only
php artisan kb:normalize-content             # rewrites database/seeders/content/GS-*.json
php artisan db:seed --class=KbContentSeeder
```

The command copies the originals to `storage/app/kb-content-backup-<timestamp>/`, marks each file `"normalized": true` and skips it on later runs. Articles flagged `review:` in the report (several approved replies, or no reply found) need a manual look in the admin panel. Back up the database before reseeding.

## Phase 5 — Analytics & quality

- Admin dashboard widgets: published/pending counts, zero-result searches, article helpfulness.
- Search logs filter «بدون نتائج فقط»; team leaders can open التقارير.
- Agent hub shows **يجب قراءته** training articles.
- Digital escalate views show Accounts ticket checklist.
- Agents link POS once (username, password, Google Authenticator). KB stores the POS token encrypted until `pos_token_expires_at`. «تصعيد CRM» opens a modal and creates the ticket through POS.
- Publishing an article sends a database notification to admin/manager/team_leader.
