<?php

namespace App\Repositories\Admin;

use App\Interfaces\Admin\BlockRepositoryInterface;
use App\Models\Block;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Carbon\Carbon;

class BlockRepository implements BlockRepositoryInterface
{
    protected Block $model;
    protected int $timestamp;

    public function __construct(Block $block)
    {
        $this->model = $block;
        $this->timestamp = Carbon::now()->timestamp;
    }

    public function createBlock(string $name, int $hospitalId): Model
    {
        $data = [
            'name'        => $name,
            'hospital_id' => $hospitalId,
            'created_at'  => $this->timestamp,
            'updated_at'  => $this->timestamp,
        ];

        return $this->model->create($data);
    }

    public function deleteBlock($id): bool
    {
        $record = $this->model->find($id);
        if (!$record) {
            throw new ModelNotFoundException(trans('messages.admin.block_not_found'));
        }
        return $record->delete();
    }

    public function getAllBlocks(array $filters, int $perPage): LengthAwarePaginator
    {
        $query = $this->model->query();

        if (!empty($filters['name'])) {
            $query->where('name', 'like', '%' . $filters['name'] . '%');
        }
        if (!empty($filters['hospital_id'])) {
            $query->where('hospital_id', $filters['hospital_id']);
        }

        return $query->paginate($perPage);
    }

    public function getBlockById($id): Model
    {
        return $this->model->findOrFail($id);
    }

    public function updateBlock(int $id, ?string $name = null, ?int $hospitalId = null): Model
    {
        $record = $this->model->findOrFail($id);

        if (!is_null($name)) {
            $record->name = $name;
        }

        if (!is_null($hospitalId)) {
            $record->hospital_id = $hospitalId;
        }

        $record->updated_at = $this->timestamp;
        $record->save();

        return $record;
    }
    
}