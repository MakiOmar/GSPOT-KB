<?php

namespace App\Services;

use Illuminate\Support\Str;

/**
 * Turns an imported article (whole chat answer stored in description + one step)
 * into structured fields: overview, step cards, full approved reply, internal notes.
 */
class KbContentNormalizer
{
    private const NOTE_PATTERN = '/^\*\*(ملاحظة(?!\s+مهمة)[^*]*|مقترح للديفيلوبر[^*]*|اقتراح وقائي[^*]*)\*\*/u';

    private const KEYWORDS_PATTERN = '/^\*\*(كلمات البحث|Search Keywords)\s*[:：]?\s*\*\*/u';

    private const STEP_PATTERN = '/^\*\*\s*(?:Step|الخطوة)\s*(\d+)\s*(?:[–—-]\s*([^*]+?))?\s*\*\*$/u';

    private const CUT_PATTERN = '/^#{1,3}\s*(السؤال|الخطوة الجاية|Games Spot Knowledge Base|تقدم الـ\s*Knowledge Base)|^\*\*Knowledge Base Progress\*\*/u';

    private const STAFF_PATTERN = '/^\*\*(تعليمات للموظف|تنبيه للموظف|ممنوع على الموظف)/u';

    private const REPLY_HEADING_PATTERN = '/^#{2,4}\s*الرد/u';

    private const DROPPED_SECTION_PATTERN = '/شجرة اتخاذ القرار/u';

    /**
     * @param  array<string, mixed>  $article  Seed JSON structure
     * @return array{article: array<string, mixed>, warnings: list<string>, dropped: string}
     */
    public function normalize(array $article): array
    {
        $warnings = [];
        $body = (string) ($article['steps'][0]['body'] ?? $article['description'] ?? '');

        [$lines, $dropped] = $this->cleanLines($body);
        $blocks = $this->toBlocks($lines);

        $notes = [];
        $keywords = [];
        $blocks = $this->extractMarked($blocks, $notes, $keywords);

        $replies = [];
        $blocks = $this->extractReplies($blocks, $replies);

        $blocks = $this->promoteCaseLabels($blocks);
        [$intro, $sections] = $this->toSections($blocks);

        $steps = [];
        $description = $this->buildIntro($intro, $steps);

        foreach ($sections as $section) {
            if (preg_match(self::DROPPED_SECTION_PATTERN, $section['title'])) {
                continue;
            }
            $text = $this->renderBlocks($this->stepsToList($section['blocks']));
            if ($text === '') {
                continue;
            }
            $steps[] = ['title' => $section['title'], 'body' => $text];
        }

        $out = $article;
        $out['description'] = $description !== '' ? $description : null;
        $out['steps'] = $steps;

        if ($replies !== []) {
            $first = array_shift($replies);
            $out['approved_reply'] = $this->toWhatsapp($first['text']);
            if ($replies !== []) {
                $warnings[] = 'multiple replies: '.count($replies).' extra kept as step cards';
                foreach ($replies as $reply) {
                    $steps[] = ['title' => $reply['title'], 'body' => $reply['text']];
                }
                $out['steps'] = $steps;
            }
        } elseif (($article['source'] ?? '') !== 'stub') {
            $warnings[] = 'no approved reply section found; kept existing value';
        }

        $out['internal_notes'] = $notes !== [] ? implode("\n\n", $notes) : null;

        if ($keywords !== []) {
            $out['title_en_search'] = trim(($article['title_en_search'] ?? '').' '.implode(' ', $keywords));
        }

        if ($out['description'] === null && $steps === []) {
            $warnings[] = 'empty article after cleaning';
        }

        return ['article' => $out, 'warnings' => $warnings, 'dropped' => $dropped];
    }

    /**
     * @return array{0: list<string>, 1: string} cleaned lines and the cut-off tail text
     */
    private function cleanLines(string $body): array
    {
        $raw = array_map(
            fn (string $l): string => trim(preg_replace('/^[\s\x{00A0}]+|[\s\x{00A0}]+$/u', '', $l) ?? ''),
            preg_split('/\R/u', $body) ?: []
        );

        $lines = [];
        $started = false;
        $tail = [];
        $cut = false;

        foreach ($raw as $line) {
            if ($cut) {
                $tail[] = $line;

                continue;
            }

            if (! $started) {
                if ($this->isPrefixLine($line)) {
                    continue;
                }
                $started = true;
            }

            if (preg_match(self::CUT_PATTERN, $line)) {
                $cut = true;
                $tail[] = $line;

                continue;
            }

            if ($line === '---' || preg_match('/^Department:/u', $line)) {
                continue;
            }

            if ($line !== '' && preg_match('/^[*_\s]+$/u', $line)) {
                $line = '';
            }

            $lines[] = $line;
        }

        $dropped = Str::limit(trim(preg_replace('/\s+/u', ' ', implode(' ', $tail)) ?? ''), 90);

        return [$lines, $dropped];
    }

    private function isPrefixLine(string $line): bool
    {
        if ($line === '' || $line === '---') {
            return true;
        }

        if (preg_match('/^#{1,3}\s*(GS-|السؤال|Games Spot Knowledge Base)/u', $line)) {
            return true;
        }

        if (preg_match('/^Department:/u', $line)) {
            return true;
        }

        return (bool) preg_match('/^[A-Za-z][A-Za-z0-9 &.,\/–()-]{2,60}$/u', $line);
    }

    /**
     * @param  list<string>  $lines
     * @return list<string> blocks separated by blank lines
     */
    private function toBlocks(array $lines): array
    {
        $blocks = [];
        $current = [];

        foreach ($lines as $line) {
            if ($line === '') {
                if ($current !== []) {
                    $blocks[] = implode("\n", $current);
                    $current = [];
                }

                continue;
            }
            $current[] = $line;
        }

        if ($current !== []) {
            $blocks[] = implode("\n", $current);
        }

        return $blocks;
    }

    /**
     * @param  list<string>  $blocks
     * @param  list<string>  $notes
     * @param  list<string>  $keywords
     * @return list<string>
     */
    private function extractMarked(array $blocks, array &$notes, array &$keywords): array
    {
        $kept = [];

        foreach ($blocks as $block) {
            if (preg_match(self::KEYWORDS_PATTERN, $block)) {
                $keywords[] = trim(preg_replace(self::KEYWORDS_PATTERN, '', $block) ?? '', " .\n");

                continue;
            }

            if (preg_match(self::NOTE_PATTERN, $block)) {
                $notes[] = trim(str_replace('**', '', $block));

                continue;
            }

            $kept[] = $block;
        }

        return $kept;
    }

    /**
     * @param  list<string>  $blocks
     * @param  list<array{title: string, text: string}>  $replies
     * @return list<string>
     */
    private function extractReplies(array $blocks, array &$replies): array
    {
        $kept = [];
        $count = count($blocks);

        for ($i = 0; $i < $count; $i++) {
            $block = $blocks[$i];

            if (! preg_match(self::REPLY_HEADING_PATTERN, $block)) {
                $kept[] = $block;

                continue;
            }

            $parts = [];
            while ($i + 1 < $count && ! str_starts_with($blocks[$i + 1], '#') && ! preg_match(self::STAFF_PATTERN, $blocks[$i + 1])) {
                $parts[] = $blocks[++$i];
            }

            $text = trim(implode("\n\n", $parts));
            if ($text !== '') {
                $replies[] = ['title' => $this->headingText($block), 'text' => $text];
            }
        }

        return $kept;
    }

    /**
     * Bold-only case labels ("**الحالة الأولى: ...**") act as section headings.
     *
     * @param  list<string>  $blocks
     * @return list<string>
     */
    private function promoteCaseLabels(array $blocks): array
    {
        return array_map(function (string $block): string {
            if (preg_match('/^\*\*(الحالة [^*]+)\*\*$/u', $block, $m)) {
                return '### '.trim($m[1], ' :');
            }

            return $block;
        }, $blocks);
    }

    /**
     * @param  list<string>  $blocks
     * @return array{0: list<string>, 1: list<array{title: string, blocks: list<string>}>}
     */
    private function toSections(array $blocks): array
    {
        $intro = [];
        $sections = [];
        $current = null;

        foreach ($blocks as $block) {
            if (preg_match('/^#{1,4}\s/u', $block) && ! str_contains($block, "\n")) {
                if ($current !== null) {
                    $sections[] = $current;
                }
                $current = ['title' => $this->headingText($block), 'blocks' => []];

                continue;
            }

            if ($current === null) {
                $intro[] = $block;
            } else {
                $current['blocks'][] = $block;
            }
        }

        if ($current !== null) {
            $sections[] = $current;
        }

        return [$intro, $sections];
    }

    private function headingText(string $block): string
    {
        $text = trim(preg_replace('/^#+\s*/u', '', $block) ?? '');
        $text = trim(preg_replace('/^GS-[A-Z]+-\d+\s*\|\s*/u', '', $text) ?? '');

        return trim(preg_replace('/\s*[–-]\s*Approved Response$/u', '', $text) ?? '');
    }

    /**
     * Intro blocks become the description; flat Step blocks become step cards.
     *
     * @param  list<string>  $intro
     * @param  list<array{title: string, body: string}>  $steps
     */
    private function buildIntro(array $intro, array &$steps): string
    {
        $firstStep = null;
        foreach ($intro as $i => $block) {
            if (preg_match(self::STEP_PATTERN, $block)) {
                $firstStep = $i;
                break;
            }
        }

        if ($firstStep === null) {
            return $this->renderBlocks($intro);
        }

        $before = array_slice($intro, 0, $firstStep);
        if ($before !== [] && $this->isLabel(end($before))) {
            array_pop($before);
        }

        $current = null;
        foreach (array_slice($intro, $firstStep) as $block) {
            if (preg_match(self::STEP_PATTERN, $block, $m)) {
                if ($current !== null) {
                    $steps[] = $this->finishStep($current);
                }
                $title = 'الخطوة '.$m[1].(isset($m[2]) && trim($m[2]) !== '' ? ' – '.trim($m[2]) : '');
                $current = ['title' => $title, 'blocks' => []];

                continue;
            }

            if ($this->isLabel($block)) {
                if ($current !== null) {
                    $steps[] = $this->finishStep($current);
                }
                $current = ['title' => trim(str_replace('**', '', $block), ' :'), 'blocks' => []];

                continue;
            }

            $current['blocks'][] = $block;
        }

        if ($current !== null) {
            $steps[] = $this->finishStep($current);
        }

        return $this->renderBlocks($before);
    }

    /**
     * @param  array{title: string, blocks: list<string>}  $step
     * @return array{title: string, body: string}
     */
    private function finishStep(array $step): array
    {
        return ['title' => $step['title'], 'body' => $this->renderBlocks($step['blocks'])];
    }

    private function isLabel(string $block): bool
    {
        return (bool) preg_match('/^\*\*[^*\n]+\*\*$/u', $block) && ! preg_match(self::STEP_PATTERN, $block);
    }

    /**
     * Inside a case section, "**Step N**" + text blocks collapse into a numbered list.
     *
     * @param  list<string>  $blocks
     * @return list<string>
     */
    private function stepsToList(array $blocks): array
    {
        $out = [];
        $item = null;

        $flush = function () use (&$out, &$item): void {
            if ($item === null) {
                return;
            }
            $text = trim(preg_replace('/\s+/u', ' ', implode(' ', $item['text'])) ?? '');
            $label = $item['title'] !== '' ? '**'.$item['title'].':** ' : '';
            $line = $item['n'].'. '.$label.$text;
            $last = count($out) - 1;
            if ($last >= 0 && preg_match('/^\d+\. /u', $out[$last])) {
                $out[$last] .= "\n".$line;
            } else {
                $out[] = $line;
            }
            $item = null;
        };

        foreach ($blocks as $block) {
            if (preg_match(self::STEP_PATTERN, $block, $m)) {
                $flush();
                $item = ['n' => $m[1], 'title' => trim($m[2] ?? ''), 'text' => []];

                continue;
            }

            if ($item !== null && ! $this->isLabel($block) && ! str_starts_with($block, '#')) {
                $item['text'][] = $block;

                continue;
            }

            $flush();
            $out[] = $block;
        }

        $flush();

        return $out;
    }

    /**
     * @param  list<string>  $blocks
     */
    private function renderBlocks(array $blocks): string
    {
        return trim(implode("\n\n", $blocks));
    }

    /**
     * Customer replies are pasted into WhatsApp, where bold uses single asterisks.
     */
    private function toWhatsapp(string $text): string
    {
        return trim(preg_replace('/\*\*(.+?)\*\*/su', '*$1*', $text) ?? $text);
    }
}
