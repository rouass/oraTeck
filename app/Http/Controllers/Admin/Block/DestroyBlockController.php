<?php

namespace App\Http\Controllers\Admin\Block;

use App\Services\Admin\BlockService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\Admin\BlockRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class DestroyBlockController
{
    public function __construct(private readonly BlockRepositoryInterface $blockRepositoryInterface)
    {
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $this->blockRepositoryInterface->deleteBlock($id);
            return ApiResponseClass::sendResponse(null,trans('messages.admin.block_deleted'),Response::HTTP_OK,true);
        }catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.block_not_found'), Response::HTTP_NOT_FOUND, false);
        }catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}