<?php

namespace App\Support;

class EscalationCategory
{
    public const ACCOUNTING = 'accounting';

    public const DIGITAL_ACCOUNTS = 'digital_accounts';

    public const PHYSICAL_PRODUCTS = 'physical_products';

    public const ADMINISTRATION_CONTACT = 'administration_contact';

    public const GENERAL = 'general';

    /**
     * @return list<string>
     */
    public static function slugs(): array
    {
        return [
            self::ACCOUNTING,
            self::DIGITAL_ACCOUNTS,
            self::PHYSICAL_PRODUCTS,
            self::ADMINISTRATION_CONTACT,
            self::GENERAL,
        ];
    }

    public static function isValid(?string $slug): bool
    {
        return is_string($slug) && in_array($slug, self::slugs(), true);
    }

    public static function normalize(?string $slug): string
    {
        return self::isValid($slug) ? $slug : self::GENERAL;
    }

    /**
     * Default escalation category for a knowledge-base article browse category.
     */
    public static function forArticleSlug(?string $articleSlug): string
    {
        return match ($articleSlug) {
            'digital-games-accounts' => self::DIGITAL_ACCOUNTS,
            'orders-online', 'shipping-delivery', 'warranty-replacement', 'maintenance' => self::PHYSICAL_PRODUCTS,
            default => self::GENERAL,
        };
    }

    /**
     * @return array<string, string>
     */
    public static function labels(): array
    {
        return [
            self::ACCOUNTING => 'المحاسبة والمالية',
            self::DIGITAL_ACCOUNTS => 'الحسابات الرقمية',
            self::PHYSICAL_PRODUCTS => 'المنتجات الفعلية',
            self::ADMINISTRATION_CONTACT => 'طلبات التواصل مع الإدارة',
            self::GENERAL => 'عام',
        ];
    }

    public static function label(?string $slug): string
    {
        $labels = self::labels();

        return $labels[self::normalize($slug)] ?? $labels[self::GENERAL];
    }
}
