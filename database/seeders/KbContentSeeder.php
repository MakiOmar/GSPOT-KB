<?php

namespace Database\Seeders;

use App\Models\KbArticle;
use App\Models\KbCategory;
use App\Models\KbDecisionTree;
use App\Models\KbReplyTemplate;
use App\Models\KbSynonym;
use App\Support\EscalationCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class KbContentSeeder extends Seeder
{
    public function run(): void
    {
        $dir = database_path('seeders/content');

        $categories = json_decode(File::get($dir.'/categories.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($categories as $category) {
            KbCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [
                    'name' => $category['name'] ?? $category['name_ar'] ?? $category['slug'],
                    'icon' => $category['icon'] ?? null,
                    'sort' => $category['sort'] ?? 0,
                    'is_active' => (bool) ($category['active'] ?? $category['is_active'] ?? true),
                ]
            );
        }

        $synonyms = json_decode(File::get($dir.'/synonyms.json'), true, 512, JSON_THROW_ON_ERROR);
        foreach ($synonyms as $synonym) {
            KbSynonym::query()->updateOrCreate(
                ['term' => $synonym['term']],
                ['aliases' => $synonym['aliases']]
            );
        }

        $categoryIds = KbCategory::query()->pluck('id', 'slug');

        foreach (File::files($dir) as $file) {
            $name = $file->getFilename();
            if (! str_starts_with($name, 'GS-') || $file->getExtension() !== 'json') {
                continue;
            }

            $data = json_decode(File::get($file->getPathname()), true, 512, JSON_THROW_ON_ERROR);
            $categoryId = $categoryIds[$data['category_slug']] ?? null;
            if (! $categoryId) {
                continue;
            }

            $status = $data['status'] ?? 'draft';
            $escalation = is_array($data['escalation'] ?? null) ? $data['escalation'] : [];
            if (! EscalationCategory::isValid(isset($escalation['category']) && is_string($escalation['category']) ? $escalation['category'] : null)) {
                $escalation['category'] = EscalationCategory::forArticleSlug($data['category_slug'] ?? null);
            }

            $article = KbArticle::query()->updateOrCreate(
                ['code' => $data['code']],
                [
                    'category_id' => $categoryId,
                    'title' => $data['title'],
                    'title_en_search' => $data['title_en_search'] ?? null,
                    'description' => $data['description'] ?? null,
                    'symptoms' => $data['symptoms'] ?? null,
                    'steps' => $data['steps'] ?? [],
                    'escalation' => $escalation === [] ? null : $escalation,
                    'approved_reply' => $data['approved_reply'] ?? null,
                    'internal_notes' => $data['internal_notes'] ?? null,
                    'responsible_dept' => $data['responsible_dept'] ?? null,
                    'status' => $status,
                    'featured' => (bool) ($data['featured'] ?? false),
                    'customer_safe' => (bool) ($data['customer_safe'] ?? true),
                    'must_read' => (bool) ($data['must_read'] ?? in_array($data['code'], ['GS-DIG-001', 'GS-DIG-004', 'GS-ORD-001'], true)),
                    'related_codes' => $data['related_codes'] ?? [],
                    'published_at' => $status === KbArticle::STATUS_PUBLISHED ? now() : null,
                ]
            );

            if (! empty($data['approved_reply'])) {
                KbReplyTemplate::query()->updateOrCreate(
                    [
                        'article_id' => $article->id,
                        'name' => 'الرد المعتمد',
                        'channel' => 'whatsapp',
                    ],
                    [
                        'body' => $data['approved_reply'],
                        'is_active' => true,
                    ]
                );
            }

            if (! empty($data['decision_tree']['nodes'])) {
                KbDecisionTree::query()->updateOrCreate(
                    [
                        'article_id' => $article->id,
                        'name' => 'شجرة القرار — '.$article->code,
                    ],
                    [
                        'nodes' => $data['decision_tree'],
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
