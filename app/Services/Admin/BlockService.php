<?php

namespace App\Services\Admin;

use App\Repositories\Admin\BlockRepository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Exceptions\InvalidCredentialsException;
use Symfony\Component\HttpFoundation\Response;

class BlockService
{
    protected $blockRepository;

    public function __construct(BlockRepository $blockRepository)
    {
        $this->blockRepository = $blockRepository;
    }

    public function getAllBlocks(array $filters, int $perPage): LengthAwarePaginator
    {
        return $this->blockRepository->getAllPaginated($filters, $perPage);
    }

    public function getBlockById(int $id): Model
    {
        $block = $this->blockRepository->findById($id);
        if (!$block) {
            throw new InvalidCredentialsException(trans('messages.admin.block_not_found'), Response::HTTP_NOT_FOUND);
        }
        return $block;
    }

    public function createBlock(array $data): Model
    {
        return $this->blockRepository->create($data);
    }

    public function updateBlock(int $id, array $data): Model
    {
        $block = $this->blockRepository->update($id, $data);
        if (!$block) {
            throw new InvalidCredentialsException(trans('messages.admin.block_not_found'), Response::HTTP_BAD_REQUEST);
        }
        return $block;
    }

    public function deleteBlock(int $id): bool
    {
        $deleted = $this->blockRepository->delete($id);
        if (!$deleted) {
            throw new InvalidCredentialsException(trans('messages.admin.block_not_found'), Response::HTTP_BAD_REQUEST);
        }
        return $deleted;
    }
}