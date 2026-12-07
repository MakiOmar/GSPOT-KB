# Games Spot — Internal Knowledge Base Hub

Arabic-UI Laravel + Filament hub for call-center SOPs (Primary/Secondary, game lock, orders, warranty, …).

## Quick start (WAMP)

1. App path: `d:\wamp64\www\gamesspot-kb`
2. MySQL database `gamesspot_kb` (utf8mb4)
3. Copy `.env.example` → `.env` and set DB + `APP_URL`
4. `composer install`
5. `php artisan migrate --seed`
6. Open `http://localhost:8080/gamesspot-kb/public/agent` (Apache is on port 8080; port 80 is IIS)

**Agent** (`/agent`): `agent@gamesspot.local` / `password`  
**Admin** (`/admin`): `manager@gamesspot.local` / `password` (agent accounts cannot open Admin)

`APP_URL` and `ASSET_URL` must both be `http://localhost:8080/gamesspot-kb/public` or Filament CSS and Livewire load from the wrong port and the panel renders unstyled.

`npm install` then `npm run build` compiles the panel theme (`resources/css/filament/theme.css`) so agent and admin pages pick up their Tailwind classes.

## Panels

| Path | Audience |
|------|----------|
| `/agent` | Call-center agents — search, articles, decision trees, favorites |
| `/admin` | Managers — CMS, approval, synonyms, analytics logs |
| `/guide` | Arabic step-by-step user guide with screenshots (login required, any staff role) |

## Docs

- [CONFIGURATION.md](docs/CONFIGURATION.md)
- Article content format and `kb:normalize-content` cleanup command: see CONFIGURATION.md, section «Article content format»
- [AI_ASSISTANT.md](docs/AI_ASSISTANT.md) — OpenAI grounded assistant (staff UI + `POST /api/v1/ask`)
- [SUPPORTCHAT_BRIDGE.md](docs/SUPPORTCHAT_BRIDGE.md) — machine API for POS SupportChat
- [GUIDE_MAINTENANCE.md](docs/GUIDE_MAINTENANCE.md) — how to update the `/guide` pages and screenshots

## AI (OpenAI)

1. Set `OPENAI_API_KEY` in `.env`
2. Staff: `/agent/ai-assistant`
3. Machines: `POST /api/v1/ask` with Bearer `KB_MACHINE_API_TOKEN`

## Stack

Laravel 13, Filament 5, Spatie Permission, MySQL on WAMP, OpenAI via Laravel HTTP client.
