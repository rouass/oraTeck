<?php

namespace App\Services;

use App\Interfaces\BaseRepositoryInterface;

use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Classes\ApiResponseClass;
use Illuminate\Support\Facades\DB;

class BaseService
{
    protected $repository;

    public function __construct(BaseRepositoryInterface $repository)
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
            return $this->repository->create($data);
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
            throw new \Exception(trans('messages.error_occurred'));
        }
    }

    public function update($id, array $data)
    {   
        $record = $this->findById($id);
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
