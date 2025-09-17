<?php

namespace App\Console\Commands;

use App\Jobs\FetchArticlesJob;
use Illuminate\Console\Command;

class FetchArticlesCommand extends Command
{
    protected $signature = 'news:fetch {--q=} {--providers=} {--since=}';
    protected $description = 'Fetch news from providers and store locally';

    public function handle(): int
    {
        $providers = $this->option('providers');
        $only = $providers ? array_map('trim', explode(',', $providers)) : null;

        FetchArticlesJob::dispatch(
            q: $this->option('q'),
            onlyProviders: $only,
            sinceIso: $this->option('since')
        );

        $this->info('Dispatched fetch job.');

        return self::SUCCESS;
    }
}
