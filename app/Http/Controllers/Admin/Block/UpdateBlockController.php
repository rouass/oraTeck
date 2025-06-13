<?php

namespace App\Http\Controllers\Admin\Block;

use App\Http\Requests\Admin\Block\UpdateBlockRequest;
use App\Interfaces\Admin\BlockRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdateBlockController
{
    public function __construct(private readonly BlockRepositoryInterface $blockRepositoryInterface)
    {
    }

    public function __invoke(UpdateBlockRequest $request, $id): JsonResponse
    {
        try {
            $data = $this->getBlockUpdateData($request);
            $block = $this->blockRepositoryInterface->updateBlock(
                $id, 
                $data['name'], 
                $data['hospital_id'],
                $data['floor_number'],
                $data['capacity']
            );

            return ApiResponseClass::sendResponse($block, trans('messages.admin.block_updated'), Response::HTTP_OK, true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.block_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getBlockUpdateData(UpdateBlockRequest $request): array
    {
        return [
            'name' => $request->input('name'),
            'hospital_id' => $request->input('hospital_id'),
            'floor_number' => $request->input('floor_number'),
            'capacity' => $request->input('capacity'),
        ];
    }
}