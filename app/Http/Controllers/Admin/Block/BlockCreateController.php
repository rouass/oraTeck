<?php

namespace App\Http\Controllers\Admin\Block;

use App\Services\Admin\BlockService;
use App\Http\Requests\Admin\Block\BlockCreateRequest;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class BlockCreateController
{
    protected $blockService;

    public function __construct(BlockService $blockService)
    {
        $this->blockService = $blockService;
    }

    public function __invoke(BlockCreateRequest $request): JsonResponse
    {
        try {
            $block = $this->blockService->createBlock($request->validated());
            return ApiResponseClass::sendResponse($block, trans('messages.admin.block_created'), Response::HTTP_CREATED,true);
        } catch (ValidationException $e) {
            return ApiResponseClass::sendResponse(['errors' => $e->errors()],trans('messages.validation_errors'),Response::HTTP_UNPROCESSABLE_ENTITY,false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}