<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use App\Repositories\BaseRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use  App\Interfaces\Admin\HospitalRepositoryInterface;

class HospitalRepository extends BaseRepository  implements HospitalRepositoryInterface
{
    public function __construct(Hospital $hospital)
    {
        parent::__construct($hospital);
    }
}