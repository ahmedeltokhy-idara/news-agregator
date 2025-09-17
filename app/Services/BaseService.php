<?php

namespace App\Services;

use App\Repositories\BaseRepository;

class BaseService
{
    protected BaseRepository $repository;

    public function __construct(BaseRepository $repository)
    {
        $this->repository = $repository;
    }

    public function all($with = [],$latest=null,$is_paginated=false)
    {
        return $this->repository->all($with,$latest,$is_paginated);
    }

    public function find($id)
    {
        return $this->repository->find($id);
    }
}