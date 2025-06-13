<?php

namespace App\Services\Admin;

use App\Repositories\Admin\BlockRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Exceptions\InvalidCredentialsException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response;

class BlockService
{
    protected $blockRepository;

    public function __construct(BlockRepository $blockRepository)
    {
        $this->blockRepository = $blockRepository;
    }

    public function getBlockById(int $id): Model
    {
        $block = $this->blockRepository->findById($id);
        if (!$block) {
            throw new ModelNotFoundException(trans('messages.admin.block_not_found'));
        }
        return $block;
    }

    public function createBlock(array $data): Model
    {
        return $this->blockRepository->createBlock(
            $data['name'],
            $data['hospital_id'],
            $data['floor_number'] ?? null,
            $data['capacity'] ?? null
        );
    }

    public function updateBlock(int $id, array $data): Model
    {
        $this->getBlockById($id);

        return $this->blockRepository->updateBlock(
            $id,
            $data['name'],
            $data['floor_number'] ?? null,
            $data['capacity'] ?? null
        );
    }

    public function deleteBlock(int $id): bool
    {
        return $this->blockRepository->deleteBlock($id);
    }

    public function getAllPaginatedBlocks(array $filters, int $perPage, $page, ?string $sortField, ?string $sortDirection): LengthAwarePaginator
    {
        return $this->blockRepository->getAllPaginatedBlocks($filters, $perPage, $sortField, $sortDirection);
    }
}