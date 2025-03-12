<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Carbon\Carbon;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    protected Department $model;
    protected int $timestamp;

    public function __construct(Department $department)
    {
        $this->model = $department;
        $this->timestamp = Carbon::now()->timestamp;
    }

    public function createDepartment(string $name, int $blockId): Model
    {
        $data = [
            'name'      => $name,
            'block_id'  => $blockId,
            'created_at'=> $this->timestamp,
            'updated_at'=> $this->timestamp,
        ];

        return $this->model->create($data);
    }

    public function updateDepartment($id, array $data): Model
    {
        $record = $this->model->findOrFail($id);

        $data['updated_at'] = $this->timestamp;

        if (!isset($data['block_id'])) {
            $data['block_id'] = $record->block_id;
        }

        $record->update($data);
        return $record;
    }

    public function deleteDepartment($id): bool
    {
        $record = $this->model->find($id);
        if (!$record) {
            throw new ModelNotFoundException("Department with ID $id not found.");
        }
        return $record->delete();
    }

    public function getAllDepartments(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }
        if (!empty($filters['block_id'])) {
            $query->where('block_id', $filters['block_id']);
        }

        return $query->paginate($perPage);
    }

    public function getDepartmentById($id): Model
    {
        return $this->model->findOrFail($id);
    }
}