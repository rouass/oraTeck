<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Models\Department;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Carbon\Carbon;
use App\Models\Block;

class DepartmentRepository implements DepartmentRepositoryInterface
{
    protected Department $model;

    public function __construct(Department $department)
    {
        $this->model = $department;
    }

    public function createDepartment(string $name, int $blockId)
    {
        $department = new Department();
        return $department
            ->setName($name)
            ->setBlockId($blockId)
            ->save();
    }

    public function updateDepartment($id, string $name, int $block_id): Model
    {
        $record = $this->getDepartmentById($id);
        if ($name) $record->setName($name);
        if ($block_id) $record->setBlockId($block_id);
        
        $record->save();
        return $record;

    }

    public function deleteDepartment($id): bool
    {
        $record = $this->model->findOrFail($id);
        if (!$record) {
            throw new ModelNotFoundException(trans('messages.admin.department_not_found'));
        }
        return $record->delete();
    }

    public function getAllDepartments(?string $search,int $per_page,int $page ,string $sort_field,string $sort_direction): LengthAwarePaginator
    {
        return $this->model->query()
        ->search($search)
        ->sort($sort_field, $sort_direction)
        ->paginate($per_page, ['*'], 'page', $page);

    }

    public function getDepartmentById($id): Model
    {
        return $this->model->findOrFail($id); 
    }

    public function getDepartmentDetails(int $id): Model
    {
        $department = $this->model->with('block.hospital')->findOrFail($id);
        return $department;
    }
    public function getDepartmentsByBlockId(int $blockId, ?string $search, int $perPage, int $page, string $sortField, string $sortDirection): LengthAwarePaginator
    {   
        $blockExists = Block::where('id', $blockId)->exists();
            
            if (!$blockExists) {
                throw new ModelNotFoundException(trans('messages.admin.block_not_found'));
            }
            
            $query = $this->model->query()->where('block_id', $blockId);
            
            if (!empty($search)) {
                $query->search($search);
            }
            
            $query->sort($sortField, $sortDirection);
            $countBeforePagination = $query->count();
            $result = $query->paginate($perPage, ['*'], 'page', $page);
            
            return $result;

    }

}