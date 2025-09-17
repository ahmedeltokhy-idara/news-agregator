<?php


namespace App\Jobs;

use App\Models\Source;
use App\News\ArticleIngestor;
use Database\Factories\SourceFactory;
use Carbon\CarbonImmutable;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class FetchArticlesJob //implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public ?string $q = null,
        public ?array  $onlyProviders = null, // e.g. ['newsapi','guardian']
        public ?string $sinceIso = null
    )
    {
    }

    public function handle(ArticleIngestor $ingestor, SourceFactory $factory): void
    {

        $query = Source::query();
        if ($this->onlyProviders) {
            $query->whereIn('slug', $this->onlyProviders);
        }

        $sources = $query->get();


        foreach ($sources as $source) {
            $since = $this->sinceIso
                ? new CarbonImmutable($source->synced_at)
                : now()->subHours(12)->toImmutable();

            try {
                $provider = $factory->make($source);
                $articles = $provider->fetch($source, $since, ['q' => $this->q]);

                foreach ($articles as $dto) {
                    $ingestor->upsert($source->slug, $dto);
                }

                logger()->info("Fetched " . count($articles) . " articles from {$source->slug}");
                $source->update(['synced_at' => now()]);

            } catch (\Throwable $e) {
                logger()->error("Provider [{$source->slug}] failed: " . $e->getMessage(), [
                    'exception' => $e
                ]);
            }
        }
    }
}
