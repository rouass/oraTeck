<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Interfaces\Admin\HospitalRepositoryInterface;

class HospitalRepository implements HospitalRepositoryInterface
{
    protected $model;

    public function __construct(Hospital $hospital)
    {
        $this->model = $hospital;
    }

    public function findById($id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function getAllPaginated(?string $search, int $perPage, ?int $page, ?string $sortField, ?string $sortDirection): LengthAwarePaginator
    {
        return $this->model->query()
            ->search($search)
            ->sort($sortField, $sortDirection)
            ->paginate($perPage, ['*'], 'page', $page);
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
        $hospital = new Hospital();

        $hospital
            ->setName($name)
            ->setAddress($address)
            ->setCity($city)
            ->setState($state)
            ->setPostalCode($postalCode)
            ->setCountry($country)
            ->setEmail($email)
            ->setPhoneNumber($phoneNumber)
            ->setWebsite($website)
            ->setBedCapacity($bedCapacity);

        $hospital->save();
        return $hospital;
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
        $hospital = $this->findById($id);

        $hospital
            ->setName($name)
            ->setAddress($address)
            ->setCity($city)
            ->setState($state)
            ->setPostalCode($postalCode)
            ->setCountry($country)
            ->setEmail($email)
            ->setPhoneNumber($phoneNumber)
            ->setWebsite($website)
            ->setBedCapacity($bedCapacity);

        $hospital->save();
        return $hospital;
    }

    public function delete($id): bool
    {
        $record = $this->model->find($id);

        if (!$record) {
            throw new ModelNotFoundException(trans('messages.admin.hospital_not_found'));
        }

        return $record->delete();
    }

    public function isPatientRegistered(int $hospitalId, int $patientId): bool
    {
        $hospital = $this->findById($hospitalId);

        if (!$hospital) {
            return false;
        }

        return $hospital->isPatientRegistered($patientId);
    }
}