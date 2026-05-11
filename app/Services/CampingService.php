<?php

namespace App\Services;

use App\Repositories\CampingRepository;

class CampingService
{
    protected $repository;

    public function __construct(CampingRepository $repository)
    {
        $this->repository = $repository;
    }

    public function listAllCamping()
    {
        return $this->repository->getAll();
    }

    public function storeCamping(array $data)
    {
        return $this->repository->create($data);
    }
}