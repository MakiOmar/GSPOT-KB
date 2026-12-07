<?php

namespace App\Console\Commands;

use App\Services\KbContentNormalizer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class KbNormalizeContent extends Command
{
    protected $signature = 'kb:normalize-content
        {--dry-run : Print a report without writing any file}
        {--code= : Only process one article code}
        {--show : Print the cleaned result for each article}';

    protected $description = 'Clean imported KB seed articles into overview, step cards, full approved reply and internal notes';

    public function handle(KbContentNormalizer $normalizer): int
    {
        $dir = database_path('seeders/content');
        $dry = (bool) $this->option('dry-run');
        $only = $this->option('code');

        $files = collect(File::files($dir))
            ->filter(fn ($f): bool => str_starts_with($f->getFilename(), 'GS-') && $f->getExtension() === 'json')
            ->filter(fn ($f): bool => ! $only || $f->getFilenameWithoutExtension() === $only)
            ->values();

        if ($files->isEmpty()) {
            $this->error('No article files found.');

            return self::FAILURE;
        }

        if (! $dry) {
            $backup = storage_path('app/kb-content-backup-'.now()->format('Ymd-His'));
            File::makeDirectory($backup, 0755, true);
        }

        $review = 0;
        $done = 0;

        foreach ($files as $file) {
            $data = json_decode(File::get($file->getPathname()), true, 512, JSON_THROW_ON_ERROR);

            if (! empty($data['normalized'])) {
                $this->line($data['code'].': already normalized, skipped');

                continue;
            }

            $result = $normalizer->normalize($data);
            $article = $result['article'];
            $article['normalized'] = true;

            $this->line(sprintf(
                '%s: description %d chars, %d steps, reply %d chars, notes %s',
                $data['code'],
                mb_strlen((string) $article['description']),
                count($article['steps']),
                mb_strlen((string) ($article['approved_reply'] ?? '')),
                $article['internal_notes'] ? 'yes' : 'no',
            ));

            if ($result['dropped'] !== '') {
                $this->line('    dropped tail: '.$result['dropped']);
            }

            foreach ($result['warnings'] as $warning) {
                $this->warn('    review: '.$warning);
                $review++;
            }

            if ($this->option('show')) {
                $this->line(json_encode($article, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT));
            }

            if (! $dry) {
                File::copy($file->getPathname(), $backup.'/'.$file->getFilename());
                File::put(
                    $file->getPathname(),
                    json_encode($article, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT).PHP_EOL
                );
            }

            $done++;
        }

        $this->info(($dry ? 'Dry run: ' : 'Rewrote ').$done.' articles, '.$review.' warnings.');
        if (! $dry) {
            $this->info('Originals backed up to '.$backup);
        }

        return self::SUCCESS;
    }
}
