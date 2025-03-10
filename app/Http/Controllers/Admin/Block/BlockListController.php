<?php

namespace App\Http\Controllers\Admin\Block;

use App\Services\Admin\BlockService;
use App\Http\Requests\Admin\Block\BlockListRequest;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class BlockListController
{
    protected $blockService;

    public function __construct(BlockService $blockService)
    {
        $this->blockService = $blockService;
    }

    public function __invoke(BlockListRequest $request): JsonResponse
    {
        try {
        $filters = $request->validated();
        $perPage = $filters['per_page'] ?? 10;
        $blocks = $this->blockService->getAllBlocks($filters, $perPage);
        return ApiResponseClass::sendResponse($blocks, trans('messages.admin.block_list'),Response::HTTP_OK,true);
    }catch (\Exception $e) {
        return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
    }
}
}