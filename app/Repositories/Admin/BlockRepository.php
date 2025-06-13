<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\BlockRepositoryInterface;
use App\Models\Block;
use App\Models\Hospital;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class BlockRepository implements BlockRepositoryInterface
{
    protected Block $model;

    public function __construct(Block $block)
    {
        $this->model = $block;
    }

    public function createBlock(string $name, int $hospital_id, ?int $floor_number = null, ?int $capacity = null): Model
    {
        $block = new Block();
        $block->setName($name)
              ->setHospitalId($hospital_id);
        
        if ($floor_number !== null) {
            $block->setFloorNumber($floor_number);
        }
        
        if ($capacity !== null) {
            $block->setCapacity($capacity);
        }
        
        $block->save();
        return $block;
    }

    public function deleteBlock($id): bool
    {
        $record = $this->model->find($id);
        if (!$record) {
            throw new ModelNotFoundException(trans('messages.admin.block_not_found'));
        }
        return $record->delete();
    }

    public function getAllPaginatedBlocks(?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator
    {
        return $this->model->query()
            ->search($search)
            ->sort($sort_field, $sort_direction)
            ->paginate($per_page, ['*'], 'page', $page);
    }

    public function getBlockById($id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function updateBlock(int $id, string $name, ?int $floor_number = null, ?int $capacity = null): Model
    {
        $block = $this->model->findOrFail($id);
        
        $block->setName($name);
        
        if ($floor_number !== null) {
            $block->setFloorNumber($floor_number);
        }
        
        if ($capacity !== null) {
            $block->setCapacity($capacity);
        }
        
        $block->save();
        return $block;
    }

    public function getBlocksByHospitalId(int $hospitalId, ?string $search, int $per_page, int $page, string $sort_field, string $sort_direction): LengthAwarePaginator
    {
        $hospitalExists = Hospital::where('id', $hospitalId)->exists();
        
        if (!$hospitalExists) {
            throw new ModelNotFoundException(trans('messages.admin.hospital_not_found'));
        }
        
        $query = $this->model->query()->where('hospital_id', $hospitalId);
        
        if (!empty($search)) {
            $query->search($search);
        }
        
        $query->sort($sort_field, $sort_direction);
        $countBeforePagination = $query->count();
        $result = $query->paginate($per_page, ['*'], 'page', $page);
        
        return $result;
    }
}