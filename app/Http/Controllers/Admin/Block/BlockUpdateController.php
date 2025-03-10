<?php

namespace App\Http\Controllers\Admin\Block;

use App\Services\Admin\BlockService;
use App\Http\Requests\Admin\Block\BlockUpdateRequest;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Exceptions\InvalidCredentialsException;

class BlockUpdateController
{
    protected $blockService;

    public function __construct(BlockService $blockService)
    {
        $this->blockService = $blockService;
    }

    public function __invoke(BlockUpdateRequest $request, $id): JsonResponse
    {
        try {
            $block = $this->blockService->updateBlock($id, $request->validated());
            return ApiResponseClass::sendResponse($block,trans('messages.admin.block_updated'),Response::HTTP_OK);
        } catch (InvalidCredentialsException $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),Response::HTTP_NOT_FOUND,false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}