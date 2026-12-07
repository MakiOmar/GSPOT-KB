<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Converts decision trees between the stored shape read by the agent panel
 * ({"nodes":[{id, question, options:[{label, next}]} | {id, result}]})
 * and the step list edited in the admin form.
 */
class KbDecisionTreeForm
{
    public const TYPE_QUESTION = 'question';

    public const TYPE_RESULT = 'result';

    public static function newId(): string
    {
        return 'n'.Str::lower(Str::random(8));
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function storedNodes(mixed $stored): array
    {
        if (! is_array($stored)) {
            return [];
        }

        $list = $stored['nodes'] ?? $stored;

        return is_array($list) ? array_values(array_filter($list, 'is_array')) : [];
    }

    /**
     * @return list<array<string, mixed>>
     */
    public static function toForm(mixed $stored): array
    {
        return array_map(function (array $node): array {
            $isResult = filled($node['result'] ?? null) && blank($node['question'] ?? null);

            return [
                'id' => filled($node['id'] ?? null) ? (string) $node['id'] : self::newId(),
                'type' => $isResult ? self::TYPE_RESULT : self::TYPE_QUESTION,
                'question' => $isResult ? null : (string) ($node['question'] ?? ''),
                'options' => $isResult ? [] : array_values(array_map(
                    fn (array $option): array => [
                        'label' => (string) ($option['label'] ?? ''),
                        'next' => isset($option['next']) ? (string) $option['next'] : null,
                    ],
                    array_filter($node['options'] ?? [], 'is_array'),
                )),
                'result' => $isResult ? (string) $node['result'] : null,
            ];
        }, self::storedNodes($stored));
    }

    /**
     * @param  array<array-key, mixed>  $items
     * @return array{nodes: list<array<string, mixed>>}
     */
    public static function toStorage(array $items): array
    {
        $nodes = [];

        foreach (array_values(array_filter($items, 'is_array')) as $item) {
            $id = filled($item['id'] ?? null) ? (string) $item['id'] : self::newId();

            if (($item['type'] ?? self::TYPE_QUESTION) === self::TYPE_RESULT) {
                $nodes[] = ['id' => $id, 'result' => trim((string) ($item['result'] ?? ''))];

                continue;
            }

            $nodes[] = [
                'id' => $id,
                'question' => trim((string) ($item['question'] ?? '')),
                'options' => array_values(array_map(
                    fn (array $option): array => [
                        'label' => trim((string) ($option['label'] ?? '')),
                        'next' => (string) ($option['next'] ?? ''),
                    ],
                    array_filter($item['options'] ?? [], 'is_array'),
                )),
            ];
        }

        return ['nodes' => $nodes];
    }

    /**
     * @param  array{nodes: list<array<string, mixed>>}  $stored
     * @return list<string>
     */
    public static function errors(array $stored): array
    {
        $nodes = self::storedNodes($stored);

        if ($nodes === []) {
            return ['أضف خطوة واحدة على الأقل.'];
        }

        $ids = array_column($nodes, 'id');
        $errors = [];

        foreach ($nodes as $index => $node) {
            $step = 'الخطوة '.($index + 1);

            if (array_key_exists('result', $node)) {
                if (blank($node['result'])) {
                    $errors[] = $step.': اكتب نص النتيجة.';
                }

                continue;
            }

            if (blank($node['question'] ?? null)) {
                $errors[] = $step.': اكتب نص السؤال.';
            }

            $options = $node['options'] ?? [];

            if ($options === []) {
                $errors[] = $step.': أضف إجابة واحدة على الأقل.';
            }

            foreach ($options as $option) {
                if (blank($option['label'] ?? null)) {
                    $errors[] = $step.': كل إجابة تحتاج نصاً.';
                }

                if (! in_array($option['next'] ?? null, $ids, true)) {
                    $errors[] = $step.': اختر «الخطوة التالية» للإجابة «'.($option['label'] ?? '').'».';
                }
            }
        }

        return $errors;
    }

    /**
     * @param  array<string, mixed>  $item  A form step or a stored node.
     */
    public static function stepLabel(array $item): string
    {
        $isResult = ($item['type'] ?? null) === self::TYPE_RESULT
            || (! isset($item['type']) && array_key_exists('result', $item));

        $text = trim((string) ($isResult ? ($item['result'] ?? '') : ($item['question'] ?? '')));

        return ($isResult ? 'نتيجة: ' : 'سؤال: ').($text === '' ? '(بدون نص)' : Str::limit($text, 60));
    }

    /**
     * Flattened walk from the first step, for the admin preview.
     *
     * @return array{lines: list<array{depth: int, kind: string, text: string}>, unreachable: list<string>}
     */
    public static function outline(mixed $stored): array
    {
        $nodes = self::storedNodes($stored);
        $byId = [];

        foreach ($nodes as $node) {
            $byId[(string) ($node['id'] ?? '')] = $node;
        }

        $lines = [];
        $visited = [];

        $walk = function (?string $id, int $depth, array $path) use (&$walk, &$lines, &$visited, $byId): void {
            if ($id === null || ! isset($byId[$id])) {
                $lines[] = ['depth' => $depth, 'kind' => 'missing', 'text' => 'لم تُحدَّد الخطوة التالية'];

                return;
            }

            if (in_array($id, $path, true)) {
                $lines[] = ['depth' => $depth, 'kind' => 'loop', 'text' => 'يعود إلى: '.self::stepLabel($byId[$id])];

                return;
            }

            $visited[$id] = true;
            $node = $byId[$id];

            if (array_key_exists('result', $node)) {
                $lines[] = ['depth' => $depth, 'kind' => 'result', 'text' => (string) $node['result']];

                return;
            }

            $lines[] = ['depth' => $depth, 'kind' => 'question', 'text' => (string) ($node['question'] ?? '')];

            foreach ($node['options'] ?? [] as $option) {
                $lines[] = ['depth' => $depth + 1, 'kind' => 'answer', 'text' => (string) ($option['label'] ?? '')];
                $walk(filled($option['next'] ?? null) ? (string) $option['next'] : null, $depth + 2, [...$path, $id]);
            }
        };

        if ($nodes !== []) {
            $walk((string) ($nodes[0]['id'] ?? ''), 0, []);
        }

        $unreachable = [];

        foreach ($byId as $id => $node) {
            if (! isset($visited[$id])) {
                $unreachable[] = self::stepLabel($node);
            }
        }

        return ['lines' => $lines, 'unreachable' => $unreachable];
    }
}
