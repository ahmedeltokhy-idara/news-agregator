<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;

class BaseRepository
{
    protected Model $model;

    public function __construct(Model $model)
    {
        $this->model = $model;
    }

    public function all($with = [], $latest = null, $is_paginated = false)
    {
        $query = $this->model;
        if (!empty($with)) {
            $query = $query->with($with);
        }
        if ($latest) {
            $query = $query->latest('published_at');
        }
        if ($is_paginated) {
            return $query->paginate(20);
        }
        return $query;
    }

    public function find($id)
    {
        return $this->model->find($id);
    }

}