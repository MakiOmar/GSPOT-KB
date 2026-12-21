<?php

namespace App\Console\Commands;

use App\Models\KbArticle;
use App\Support\EscalationCategory;
use Illuminate\Console\Command;

class KbBackfillEscalationCategory extends Command
{
    protected $signature = 'kb:backfill-escalation-category {--dry-run : Report articles that would change without saving}';

    protected $description = 'Fill missing escalation.category on articles from the article browse category';

    public function handle(): int
    {
        $dry = (bool) $this->option('dry-run');
        $updated = 0;

        KbArticle::query()
            ->with('category')
            ->orderBy('id')
            ->chunkById(100, function ($articles) use ($dry, &$updated): void {
                foreach ($articles as $article) {
                    $escalation = is_array($article->escalation) ? $article->escalation : [];
                    $current = $escalation['category'] ?? null;
                    if (EscalationCategory::isValid(is_string($current) ? $current : null)) {
                        continue;
                    }

                    $escalation['category'] = EscalationCategory::forArticleSlug($article->category?->slug);
                    $updated++;

                    if ($dry) {
                        $this->line($article->code.' -> '.$escalation['category']);
                        continue;
                    }

                    $article->escalation = $escalation;
                    $article->save();
                }
            });

        $this->info(($dry ? 'Would update ' : 'Updated ').$updated.' article(s).');

        return self::SUCCESS;
    }
}
