<?php

namespace Tests\Unit;

use App\Services\KbContentNormalizer;
use PHPUnit\Framework\TestCase;

class KbContentNormalizerTest extends TestCase
{
    private function article(string $body, array $extra = []): array
    {
        return array_merge([
            'code' => 'GS-X-001',
            'title' => 'عنوان',
            'title_en_search' => 'GS-X-001 عنوان',
            'description' => mb_substr($body, 0, 50),
            'steps' => [['title' => 'الخطوات المعتمدة', 'body' => $body]],
            'approved_reply' => 'مقتطع',
        ], $extra);
    }

    public function test_it_strips_noise_extracts_reply_notes_and_drops_next_question(): void
    {
        $body = <<<'MD'
## GS-ACC-001 | عنوان

 
 Department: Digital Games & Accounts 
 Primary vs. Secondary Accounts 
 
 **سياسة Games Spot:**

 الفروع تعمل يوميًا.

 | اليوم | الموعد |
 |---|---|
 | السبت | 11 |

### الرد المعتمد للعميل

 أهلا **بحضرتك** يا فندم.

سطر ثاني.

**مقترح للديفيلوبر:** عدّل المواعيد في رمضان.

**Search Keywords:** مواعيد، فروع.

---

### تقدم الـ Knowledge Base

 **1 / 17**

## السؤال التاني: شيء آخر

نص السؤال التالي.
MD;

        $result = (new KbContentNormalizer)->normalize($this->article($body));
        $article = $result['article'];

        $this->assertStringNotContainsString('GS-ACC', (string) $article['description']);
        $this->assertStringNotContainsString('Department', (string) $article['description']);
        $this->assertStringNotContainsString('1 / 17', (string) $article['description']);
        $this->assertStringContainsString('| السبت | 11 |', $article['description']);
        $this->assertStringNotContainsString('نص السؤال', (string) $article['description']);
        $this->assertSame([], $article['steps']);
        $this->assertSame("أهلا *بحضرتك* يا فندم.\n\nسطر ثاني.", $article['approved_reply']);
        $this->assertStringContainsString('عدّل المواعيد', $article['internal_notes']);
        $this->assertStringContainsString('مواعيد، فروع', $article['title_en_search']);
        $this->assertStringContainsString('السؤال التاني', $result['dropped']);
    }

    public function test_case_sections_become_step_cards_with_numbered_lists(): void
    {
        $body = <<<'MD'
## GS-ACC-004 | قفل

**التحقق المبدئي**

- اسأل عن الرقم.

## الحالة الأولى: Primary Account

المشكلة هي Console Sharing.

 **Step 1**

 ادخل على اليوزر.

 **Step 2**

 اضغط Enable.

### الحالة الثانية: Secondary Account

 **Step 1**

 اضغط Sign In.

### الرد المبدئي المعتمد للعميل

ممكن رقم التليفون؟
MD;

        $article = (new KbContentNormalizer)->normalize($this->article($body))['article'];

        $this->assertCount(2, $article['steps']);
        $this->assertSame('الحالة الأولى: Primary Account', $article['steps'][0]['title']);
        $this->assertStringContainsString("1. ادخل على اليوزر.\n2. اضغط Enable.", $article['steps'][0]['body']);
        $this->assertSame('الحالة الثانية: Secondary Account', $article['steps'][1]['title']);
        $this->assertSame('ممكن رقم التليفون؟', $article['approved_reply']);
    }

    public function test_flat_step_blocks_become_separate_step_cards(): void
    {
        $body = <<<'MD'
## GS-ACC-002 | تركيب

**المعلومة الأساسية**

يقدر ينزل من البيت.

**خطوات التركيب**

 **Step 1 – Add User**

 يعمل يوزر.

 **Step 2 – QR Code**

 يبعت الكود.

 **تعليمات للموظف**

 - ممنوع مشاركة الباسورد.

### الرد المعتمد للعميل

تمام.
MD;

        $article = (new KbContentNormalizer)->normalize($this->article($body))['article'];

        $this->assertStringNotContainsString('خطوات التركيب', (string) $article['description']);
        $this->assertSame(
            ['الخطوة 1 – Add User', 'الخطوة 2 – QR Code', 'تعليمات للموظف'],
            array_column($article['steps'], 'title')
        );
        $this->assertSame('يعمل يوزر.', $article['steps'][0]['body']);
    }

    public function test_existing_reply_is_kept_when_no_reply_section_exists(): void
    {
        $result = (new KbContentNormalizer)->normalize($this->article('نص عادي'));

        $this->assertSame('مقتطع', $result['article']['approved_reply']);
        $this->assertNotEmpty($result['warnings']);
    }
}
