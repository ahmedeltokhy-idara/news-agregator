<?php

namespace App\Models;

use App\Scopes\ArticleFilterScope;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Article extends Model
{
//    use HasUuids;

    protected $fillable = [
        'source_id', 'external_id', 'title', 'summary', 'content', 'url', 'image_url',
        'author_name', 'language', 'published_at', 'dedup_hash', 'raw'
    ];
    protected $casts = ['published_at' => 'datetime', 'raw' => 'array'];

    public function source()
    {
        return $this->belongsTo(Source::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class);
    }

    public function author()
    {
        return $this->belongsTo(Author::class);
    }

    protected static function booted()
    {
        static::addGlobalScope(new ArticleFilterScope());
    }
}
