<?php

namespace App\Http\Controllers\Admin\Block;

use App\Services\Admin\BlockService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\Admin\BlockRepositoryInterface;

class ShowBlockController
{
    public function __construct(private readonly BlockRepositoryInterface $blockRepositoryInterface)
    {
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $block = $this->blockRepositoryInterface->getBlockById($id);
            return ApiResponseClass::sendResponse($block,trans('messages.admin.block_retrieved'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}