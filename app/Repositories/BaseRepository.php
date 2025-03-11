<?php

namespace App\Repositories;

use App\Interfaces\BaseRepositoryInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\ModelNotFoundException; 

class BaseRepository implements BaseRepositoryInterface
{
    protected $model;
    protected $timestamp;

    public function __construct(Model $model)
    {
        $this->model = $model;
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