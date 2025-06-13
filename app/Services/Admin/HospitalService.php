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

    public function create(
        string $name, 
        string $address, 
        string $city,
        string $state,
        string $postalCode,
        string $country,
        string $email,
        ?string $phoneNumber = null,
        ?string $website = null,
        int $bedCapacity = 0
    ) {
        DB::beginTransaction();
        try {
            $hospital = $this->repository->create(
                $name, 
                $address, 
                $city,
                $state,
                $postalCode,
                $country,
                $email,
                $phoneNumber,
                $website,
                $bedCapacity
            );
            DB::commit();
            return $hospital;
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function update(
        int $id,
        string $name, 
        string $address, 
        string $city,
        string $state,
        string $postalCode,
        string $country,
        string $email,
        ?string $phoneNumber = null,
        ?string $website = null,
        int $bedCapacity = 0
    ) {
        DB::beginTransaction();
        try {
            $hospital = $this->repository->update(
                $id,
                $name, 
                $address, 
                $city,
                $state,
                $postalCode,
                $country,
                $email,
                $phoneNumber,
                $website,
                $bedCapacity
            );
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

    public function getAllPaginated(
        string $search, 
        int $perPage, 
        int $page, 
        ?string $sortField, 
        ?string $sortDirection
    ) {
        return $this->repository->getAllPaginated($search, $perPage, $page, $sortField, $sortDirection);
    }
}