<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;

class HospitalRepository extends BaseRepository
{
    public function __construct(Hospital $hospital)
    {
        parent::__construct($hospital);
    }
}