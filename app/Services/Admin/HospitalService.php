<?php

namespace App\Services\Admin;

use App\Services\BaseService;
use App\Interfaces\Admin\HospitalRepositoryInterface;

class HospitalService extends BaseService
{
    public function __construct(HospitalRepositoryInterface $repository)
    {
        parent::__construct($repository);
    }
}