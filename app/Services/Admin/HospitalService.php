<?php
namespace App\Services\Admin;
use App\Repositories\Admin\HospitalRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response;
class HospitalService
{
    protected $hospitalRepository;
    
    public function __construct(HospitalRepository $hospitalRepository)
    {
        $this->hospitalRepository = $hospitalRepository;
    }

    public function getAllHospitals(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->hospitalRepository->getAllPaginated($filters, $perPage);
    }

    public function getHospitalById(int $id): ?Model
    {
        $hospital = $this->hospitalRepository->findById($id);
        if (!$hospital) {
            throw new InvalidCredentialsException(trans('messages.admin.hospital_not_found'), Response::HTTP_BAD_REQUEST);
        }
        return $hospital; 
    }

    public function createHospital(array $data): Model
    {
        return $this->hospitalRepository->create($data);
    }

    public function updateHospital(int $id, array $data): ?Model
    {
        $hospital = $this->hospitalRepository->update($id, $data);
        if (!$hospital) {
            throw new InvalidCredentialsException(trans('messages.admin.hospital_not_found'), Response::HTTP_BAD_REQUEST);
        }
        return $hospital;
    }

    public function deleteHospital(int $id): bool
    {
        $deleted = $this->hospitalRepository->delete($id);
        if (!$deleted) {
            throw new InvalidCredentialsException(trans('messages.admin.hospital_not_found'), Response::HTTP_BAD_REQUEST);
        }
        return $deleted;
    }
}