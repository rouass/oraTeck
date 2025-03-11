<?php

namespace App\Services\Admin;

use App\Services\BaseService;
use App\Interfaces\BaseRepositoryInterface;

class HospitalService extends BaseService
{
    public function __construct(BaseRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}