<?php

namespace App\Repositories;

use App\Models\CampingGround;

class CampingRepository
{
    public function getAll()
    {
        return CampingGround::all();
    }

    public function create(array $data)
    {
        return \App\Models\CampingGround::create($data);
    }
}