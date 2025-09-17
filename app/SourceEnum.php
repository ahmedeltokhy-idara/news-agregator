<?php

namespace App;

enum SourceEnum: string
{
    case NEWSAPI  = 'newsapi';
    case GUARDIAN = 'guardian';
    case NYT      = 'nyt';

    public function label():string
    {
        return match ($this) {
            self::NYT=>'NewYork Times',
            self::NEWSAPI  => 'News API',
            self::GUARDIAN => 'Guardian API',
        };

    }
}
