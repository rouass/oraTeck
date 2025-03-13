<?php

namespace App\Services\Admin;

use App\Interfaces\Admin\HospitalRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Support\Facades\DB;

class HospitalService
{
    protected $repository;

    public function __construct(HospitalRepositoryInterface $repository)
    {
        $this->repository = $repository;
    }

    public function findById($id)
    {
        $hospital = $this->repository->findById($id);
        if (!$hospital) {
            throw new ModelNotFoundException(trans('messages.admin.hospital_not_found'));
        }
        return $hospital;
    }

    
    public function create(string $name, string $address, string $email)
    {
        DB::beginTransaction();
        try {
            $hospital = $this->repository->create($name, $address, $email);
            DB::commit();
            return $hospital;
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function update(int $id, ?string $name, ?string $address, ?string $email)
    {
        DB::beginTransaction();
        try {
            $hospital = $this->repository->update($id, $name, $address, $email);
            DB::commit();
            return $hospital;
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function delete($id)
    {
        $this->findById($id); 
        return $this->repository->delete($id);
    }
    
    public function getAllPaginated(array $filters, int $perPage = 10, $page=1, ?string $sortField = null, ?string $sortDirection = 'asc')
    {
        return $this->repository->getAllPaginated($filters, $perPage, $sortField, $sortDirection);
    }
}