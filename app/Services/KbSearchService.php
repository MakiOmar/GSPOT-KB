<?php

namespace App\Services;

use App\Models\KbArticle;
use App\Models\KbSearchLog;
use App\Models\KbSynonym;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class KbSearchService
{
    /**
     * @return Collection<int, KbArticle>
     */
    public function search(string $query, bool $publishedOnly = true, bool $customerSafeOnly = false): Collection
    {
        $query = trim($query);
        $terms = $this->expandQuery($query);

        $builder = KbArticle::query()->with('category');

        if ($publishedOnly) {
            $builder->published();
        }

        if ($customerSafeOnly) {
            $builder->where('customer_safe', true);
        }

        if ($query !== '') {
            $builder->where(function ($q) use ($terms) {
                foreach ($terms as $term) {
                    $like = '%'.$term.'%';
                    $q->orWhere('code', 'like', $like)
                        ->orWhere('title', 'like', $like)
                        ->orWhere('title_en_search', 'like', $like)
                        ->orWhere('description', 'like', $like)
                        ->orWhere('symptoms', 'like', $like)
                        ->orWhere('approved_reply', 'like', $like);
                }
            });
        } else {
            $builder->where('featured', true);
        }

        $results = $builder->orderByDesc('featured')->orderBy('code')->limit(50)->get();

        KbSearchLog::query()->create([
            'user_id' => Auth::id(),
            'query' => $query !== '' ? $query : '(featured)',
            'hit_count' => $results->count(),
            'top_article_id' => $results->first()?->id,
        ]);

        return $results;
    }

    /**
     * @return list<string>
     */
    public function expandQuery(string $query): array
    {
        $query = trim($query);
        if ($query === '') {
            return [];
        }

        $terms = [$query];
        $lower = mb_strtolower($query);

        foreach (preg_split('/[\s,.;:!?؟،]+/u', $query) ?: [] as $token) {
            $token = trim($token);
            if (mb_strlen($token) >= 3) {
                $terms[] = $token;
            }
        }

        foreach (KbSynonym::query()->get() as $synonym) {
            $aliases = array_map(fn ($a) => mb_strtolower((string) $a), $synonym->aliases ?? []);
            $aliases[] = mb_strtolower($synonym->term);
            foreach ($aliases as $alias) {
                if ($alias === '') {
                    continue;
                }
                $matched = str_contains($lower, $alias) || str_contains($alias, $lower);
                if (! $matched) {
                    foreach ($terms as $term) {
                        $t = mb_strtolower($term);
                        if (str_contains($t, $alias) || str_contains($alias, $t)) {
                            $matched = true;
                            break;
                        }
                    }
                }
                if ($matched) {
                    $terms[] = $synonym->term;
                    foreach ($synonym->aliases ?? [] as $extra) {
                        $terms[] = (string) $extra;
                    }
                    break;
                }
            }
        }

        return array_values(array_unique(array_filter($terms)));
    }
}
