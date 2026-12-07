<?php

namespace App\Services;

use App\Models\KbArticle;
use App\Models\KbCategory;
use Illuminate\Support\Facades\DB;

class KbArticleCodeGenerator
{
    /**
     * Prefixes used by the seeded articles. A category keeps one series
     * even when older articles in it used a different prefix (GS-CS-*).
     *
     * @var array<string, string>
     */
    private const PREFIXES = [
        'digital-games-accounts' => 'DIG',
        'orders-online' => 'ORD',
        'shipping-delivery' => 'SHP',
        'warranty-replacement' => 'WAR',
        'maintenance' => 'MNT',
        'products-inventory' => 'INV',
        'finance-payments' => 'FIN',
        'complaints-escalation' => 'CMP',
        'branches-info' => 'BRN',
        'customer-service-scripts' => 'SCR',
    ];

    /**
     * Next code in this category's series (GS-DIG-019). Call this inside the
     * create transaction so two saves cannot take the same number.
     */
    public function nextForCategoryId(int $categoryId): string
    {
        $query = KbCategory::query()->whereKey($categoryId);

        if (DB::transactionLevel() > 0) {
            $query->lockForUpdate();
        }

        $category = $query->firstOrFail();
        $prefix = $this->prefixFor($category);
        $max = 0;

        foreach (KbArticle::query()->where('code', 'like', 'GS-'.$prefix.'-%')->pluck('code') as $code) {
            if (preg_match('/^GS-'.preg_quote($prefix, '/').'-(\d+)$/', (string) $code, $matches) === 1) {
                $max = max($max, (int) $matches[1]);
            }
        }

        return sprintf('GS-%s-%03d', $prefix, $max + 1);
    }

    public function prefixFor(KbCategory $category): string
    {
        if (isset(self::PREFIXES[$category->slug])) {
            return self::PREFIXES[$category->slug];
        }

        $letters = strtoupper((string) preg_replace('/[^A-Za-z]/', '', (string) $category->slug));
        $prefix = substr($letters, 0, 3);

        if ($prefix === '') {
            return 'GEN';
        }

        return str_pad($prefix, 3, 'X');
    }
}
