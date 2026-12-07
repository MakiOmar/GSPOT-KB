# KB AI Assistant (OpenAI)

Staff and external agents (e.g. POS SupportChat) can ask questions grounded in **published** Knowledge Base articles. Retrieval is keyword/synonym search (no embeddings yet); OpenAI only sees the retrieved articles.

## Setup

1. Put your key in `.env`:

```env
KB_AI_ENABLED=true
OPENAI_API_KEY=sk-...
OPENAI_BASE_URL=https://api.openai.com/v1
OPENAI_MODEL=gpt-4o-mini
KB_MACHINE_API_TOKEN=some-long-secret
```

2. `php artisan config:clear` (or restart PHP).
3. Staff UI: `/agent/ai-assistant` (login as agent/manager).
4. Machine API: `POST /api/v1/ask` with `Authorization: Bearer {KB_MACHINE_API_TOKEN}`.

Config lives in `config/kb.php` under `ai.*` (never read `env()` in app code).

## Machine API

```http
POST /api/v1/ask
Authorization: Bearer {KB_MACHINE_API_TOKEN}
Content-Type: application/json

{
  "question": "اللعبة مقفولة على PS5",
  "audience": "customer",
  "conversation_id": null,
  "history": []
}
```

`audience`:

- `staff` — internal SOP, escalation, approved replies (agent panel default).
- `customer` — only `customer_safe` fields; no internal restrictions.

Response:

```json
{
  "data": {
    "answer": "...",
    "citations": [{"code": "GS-DIG-004", "title": "..."}],
    "conversation_id": 12,
    "retrieved_codes": ["GS-DIG-004"],
    "refused": false
  }
}
```

## Behaviour rules

- Answers must follow retrieved articles; if none match, the model is instructed to say there is no approved knowledge.
- Conversations are stored in `kb_ai_conversations` / `kb_ai_messages` for audit.
- Uses Laravel HTTP client (Guzzle 8). The `openai-php/laravel` package is **not** used (Guzzle 7 conflict with Laravel 13).

## POS SupportChat bridge

Later, add a SupportChat tool that `POST`s here with `audience=customer` and injects `answer` + citation codes into the storefront assistant. See also [SUPPORTCHAT_BRIDGE.md](SUPPORTCHAT_BRIDGE.md).
