<?php

namespace App\Services;

use App\Models\Article;
use App\Repositories\ArticleRepository;

class ArticleService extends BaseService
{
    public function __construct(ArticleRepository $articleRepository)
    {
        parent::__construct($articleRepository);
    }
}