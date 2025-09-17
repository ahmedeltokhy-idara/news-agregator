<?php

namespace Database\Seeders;

use App\SourceEnum;
use Illuminate\Database\Seeder;
use App\Models\Source;

class SourcesSeeder extends Seeder
{
    public function run(): void
    {
        Source::updateOrCreate(
            [
                'slug' => SourceEnum::NEWSAPI->value
            ],
            [
                'name'   => SourceEnum::NEWSAPI->label(),
                'api_key'=> env('NEWSAPI_KEY', ''),
                'config' => [
                    'base_url' => 'https://newsapi.org/v2/everything',
                    'default_params' => [
                        'sortBy'   => 'publishedAt',
                        'pageSize' => 100,
                    ],
                ],
            ]
        );
        Source::updateOrCreate(
            [
                'slug' => SourceEnum::NYT->value
            ],
            [
                'name'   => SourceEnum::NYT->label(),
                'api_key'=> env('NYT_KEY', ''),
                'config' => [
                    'base_url' => 'https://api.nytimes.com/svc/search/v2/',
                    'default_params' => [
                        'sortBy'   => 'publishedAt',
                        'pageSize' => 100,
                    ],
                ],
            ]
        );
        Source::updateOrCreate(
            [
                'slug' => SourceEnum::GUARDIAN->value
            ],
            [
                'name'   => SourceEnum::GUARDIAN->label(),
                'api_key'=> env('GUARDIAN_KEY', ''),
                'config' => [
                    'base_url' => 'https://content.guardianapis.com/search',
                    'default_params' => [
                        'sortBy'   => 'publishedAt',
                        'pageSize' => 100,
                    ]
                ],
            ]
        );
    }
}
