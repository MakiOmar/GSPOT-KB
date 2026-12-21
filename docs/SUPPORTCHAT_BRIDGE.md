# Phase 4 — SupportChat / consumer API bridge

The Knowledge Hub owns internal SOPs. Storefront SupportChat (in POS) may later call this machine API for **customer-safe** excerpts only.

## Auth

Send header:

```http
Authorization: Bearer {KB_MACHINE_API_TOKEN}
```

Unset or wrong token → `401`.

## Endpoints

### `POST /api/v1/ask` (OpenAI grounded)

Preferred for chatbots. Sends the question to OpenAI with retrieved KB articles as context.

See [AI_ASSISTANT.md](AI_ASSISTANT.md) for payload, `audience=customer|staff`, and citations.

### `GET /api/v1/search?q=اللعبة+مقفولة`

Returns published + `customer_safe` articles:

```json
{
  "data": [
    {
      "code": "GS-DIG-004",
      "title": "...",
      "description": "...",
      "approved_reply": "...",
      "category": "الألعاب الرقمية والحسابات"
    }
  ]
}
```

Internal fields (`escalation`, `steps` internals, restrictions) are **not** included.

### `GET /api/v1/articles/{code}`

Same payload for one published customer-safe article, or `404`.

## POS integration sketch

In `SupportToolRunner`, add tool `search_kb` that HTTP GETs this API and injects results into the model context. Do **not** enable until call-center content is reviewed.

## POS escalations from the agent panel

Logged-in agents link a POS staff account. KB then creates CRM escalations through POS `/api/kb/v1/escalations`. That path is separate from this customer-safe SupportChat API.

## Not in scope yet

- Vector / RAG embeddings
- Public website KB pages
