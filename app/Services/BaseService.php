<?php

namespace App\Services;

use App\Repositories\Contracts\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Classes\ApiResponseClass;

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
        $record = $this->repository->findById($id);
        if (!$record) {
            throw new HandlerException("Record not found");
        }
        return $record;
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
        $record = $this->findById($id);
        return $this->repository->delete($id);
    }
}
