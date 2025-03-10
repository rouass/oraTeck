<?php

namespace App\Http\Controllers\Admin\Block;

use App\Services\Admin\BlockService;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\InvalidCredentialsException;

class BlockShowController
{
    protected $blockService;

    public function __construct(BlockService $blockService)
    {
        $this->blockService = $blockService;
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $block = $this->blockService->getBlockById($id);
            return ApiResponseClass::sendResponse($block, trans('messages.admin.block_retrieved'), Response::HTTP_OK,true);
        } catch (InvalidCredentialsException $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),Response::HTTP_NOT_FOUND,false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}