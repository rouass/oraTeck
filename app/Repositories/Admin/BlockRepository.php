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

    public function __construct(Block $block)
    {
        $this->model = $block;
    }

    public function createBlock(string $name, int $hospital_id)
    {   
        $block = new block();
        return $block
            ->setName($name)
            ->sethospitalId($hospital_id)
            ->save();
    }

    public function deleteBlock($id): bool
    {
        $record = $this->model->find($id);
        if (!$record) {
            throw new ModelNotFoundException(trans('messages.admin.block_not_found'));
        }
        return $record->delete();
    }

    public function getAllPaginatedBlocks(?string $search,int $per_page,int $page ,string $sort_field,string $sort_direction): LengthAwarePaginator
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

    public function updateBlock(int $id, ?string $name, ?int $hospital_id): Model
    {
        $block = $this->model->findOrFail($id);

        if ($name) $block->setName($name);
        if ($hospital_id) $hospital->setHospitalId($hospital_id);
        
        $block->save();
        return $block;
        }
}