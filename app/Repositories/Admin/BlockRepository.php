<?php

namespace App\Repositories\Admin;

use App\Models\Block;
use Symfony\Component\HttpFoundation\Response;

class BlockRepository
{
    public function createBlock(array $data): array
    {
        $block = Block::create($data);

        return [
            'success' => true,
            'statusCode' => Response::HTTP_CREATED,
            'message' => trans('messages.block_created'),
            'data' => $block,
        ];
    }

    public function deleteBlock(Block $block): array
    {
        $block->delete();

        return [
            'success' => true,
            'statusCode' => Response::HTTP_OK,
            'message' => trans('messages.block_deleted'),
        ];
    }
}