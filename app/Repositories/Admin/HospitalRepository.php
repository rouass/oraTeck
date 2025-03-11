<?php

namespace App\Repositories\Admin;

use App\Models\Hospital;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use Carbon\Carbon;

class HospitalRepository implements HospitalRepositoryInterface
{
    protected $model;
    protected $timestamp;

    public function __construct(Hospital $hospital)
    {
        $this->model = $hospital;
        $this->timestamp = Carbon::now()->timestamp;
    }

    public function getAll()
    {
        return $this->model->all();
    }

    public function getAllPaginated(array $filters = [], int $perPage = 10): LengthAwarePaginator
    {
        $query = $this->model->query();

        foreach ($filters as $key => $value) {
            if (!empty($value)) {
                $query->where($key, 'LIKE', "%$value%");
            }
        }

        return $query->paginate($perPage);
    }

    public function findById($id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function create(array $data): Model
    {
        $data['created_at'] = $this->timestamp;
        $data['updated_at'] = $this->timestamp;
        return $this->model->create($data);
    }

    public function update($id, array $data): ?Model
    {
        $record = $this->findById($id);
        if ($record) {
            $data['updated_at'] = $this->timestamp;
            $record->update($data);
        }
        return $record;
    }

    public function delete($id): bool
    {
        $record = $this->model->find($id);
        
        if (!$record) {
            throw new ModelNotFoundException("Record with ID $id not found.");
        }
        
        return $record->delete();
    }
}
