<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\HospitalRepositoryInterface;
use Illuminate\Support\Facades\DB;

class HospitalService
{
    protected $repository;

    public function __construct(HospitalRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function getAll()
    {
        return $this->repository->getAll();
    }

    public function findById($id)
    {   
        return $this->repository->findById($id);
    }

    public function create(array $data)
    {
        DB::beginTransaction();
        try {
            $hospital = $this->repository->create($data);
            DB::commit();
            return $hospital;
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function update($id, array $data)
    {   
        return $this->repository->update($id, $data);
    }

    public function delete($id)
    {
        return $this->repository->delete($id);
    }
    
    public function getAllPaginated(array $filters = [], int $perPage = 10)
    {
        return $this->repository->getAllPaginated($filters, $perPage);
    }
}
