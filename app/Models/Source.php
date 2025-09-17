<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Source extends Model
{
    protected $fillable = ['slug', 'name', 'api_key', 'config','synced_at'];
    protected $casts = ['config' => 'array', 'api_key' => 'encrypted'];
    protected $hidden = ['api_key']; //to hide the api key fron the json response of sources response

    public function articles()
    {
        return $this->hasMany(Article::class);
    }
}
