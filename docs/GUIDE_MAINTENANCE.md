# Arabic user guide (`/guide`) — maintenance

The staff guide lives inside this app at `/guide` (login required; agent, team leader, manager, admin).

| Part | Location |
|------|----------|
| Page registry (slug, title, group, audience, last update) | `config/guide.php` |
| Pages | `resources/views/guide/pages/<slug>.blade.php` |
| Layout, sidebar | `resources/views/guide/layout.blade.php`, `resources/views/guide/partials/nav.blade.php` |
| Components | `resources/views/components/guide/` (`block`, `note`, `shot`) |
| Styles | `resources/css/guide.css` (built by Vite with `npm run build`) |
| Screenshots | `public/img/guide/` (not `public/guide/`: a real folder with that name would shadow the `/guide` route on Apache) |
| Controller / route | `App\Http\Controllers\GuideController`, `guide.show` in `routes/web.php` |
| Tests | `tests/Feature/GuideTest.php` |

## Page template

Every task page follows the same order: **الهدف**, **قبل أن تبدأ**, **الخطوات**, **النتيجة المتوقعة**, **أخطاء شائعة**, then the automatic «الخطوة التالية» footer. Keep sentences short and name buttons exactly as they appear in the UI.

Screenshots use `<x-guide.shot file="…" alt="…" caption="…" :marks="[[n, x%, y%]]" :frames="[[x%, y%, w%, h%]]" />`. Marks and frames are percentages of the cropped image, so they survive a resize.

## Adding or changing a page

1. Add the slug to `config/guide.php` (title, summary, group, audience, `updated`).
2. Create `resources/views/guide/pages/<slug>.blade.php` extending `guide.layout`.
3. Update `updated` in the config whenever the page changes.
4. Run `php artisan test --filter=GuideTest` and `npm run build`.

## Which page covers which screen

| Page | Screens | Source that drives it |
|------|---------|-----------------------|
| `login` | `login`, `user-menu`, `admin-403` | `app/Filament/Auth/Login.php`, `app/Filament/Auth/Register.php`, `User::canAccessPanel` |
| `agent-hub` | `agent-hub` | `app/Filament/Agent/Pages/AgentHub.php` and its view (including the «مفضلتي» block) |
| `agent-search` | `agent-search` | `app/Services/KbSearchService.php` |
| `agent-category` | `agent-category` | `BrowseCategory.php` and its view |
| `agent-article` | `agent-article-top`, `-copy`, `-bottom` | `ViewArticle.php` and its view |
| `agent-escalation` | `agent-escalation` | `ViewArticle` view, POS link, escalate modal |
| `agent-decision-tree` | `agent-tree-question`, `agent-tree-result` | `ViewArticle.php` (tree nodes; starts at the first step) |
| `agent-feedback` | `agent-favorites` | `ViewArticle::submitFeedback`, `toggleFavorite`, `app/Filament/Agent/Pages/Favorites.php` and its view |
| `agent-ai` | `agent-ai` | `AiAssistant.php` and its view |
| `admin-overview` | `admin-login`, `admin-dashboard` | `AdminPanelProvider`, `app/Filament/Admin/Widgets/*` |
| `admin-articles` | `admin-articles-list`, `admin-approve-confirm`, `admin-article-form-1/2` | `KbArticleResource.php` |
| `admin-structure` | `admin-categories`, `admin-synonyms`, `admin-tree-form`, `admin-templates` | `KbCategoryResource`, `KbSynonymResource`, `KbDecisionTreeResource` (step builder, `app/Support/KbDecisionTreeForm.php`, preview view), `KbReplyTemplateResource` |
| `admin-analytics` | `admin-search-logs`, `admin-search-filter`, `admin-feedback` | `KbSearchLogResource`, `KbArticleFeedbackResource` |
| `admin-users` | (text only for now) | `UserResource.php`, `User::canManageUsers`, `User::approve` / `reject` |
| `flow`, `start`, `intro`, `faq`, `glossary`, `cheat-*` | none | Process and roles; re-read when workflow changes |
| `developers` | none | `config/kb.php`, `routes/api.php`, `docs/*.md` |

Change one of the sources above and the matching page is stale: update its text, retake its screenshots, and bump `updated` in `config/guide.php`.

## Retaking a screenshot

1. Log in locally as the matching role (seed users: see `docs/CONFIGURATION.md`). Never show passwords: login shots must have empty fields, and any on-screen demo-credential hint must be hidden before the shot.
2. Set the browser viewport (1280×1000 for agent pages, 1440×1000 for admin pages, device scale 1.25).
3. Save the screenshot under the same name as the existing file.
4. Crop to the area you need (CSS pixels from the top-left):

```powershell
powershell -File scripts/crop-guide-screenshot.ps1 -Name agent-hub -X 0 -Y 0 -W 1280 -H 1000
```

5. Measure the callout positions (`getBoundingClientRect` of each target ÷ crop size × 100) and update the `marks` and `frames` in the page.
6. Check the page in the browser at `/guide/<slug>`.

Use only seed or demo data. No real customer names, phone numbers, or tokens in screenshots.
