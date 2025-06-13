<?php

namespace App\Http\Controllers\Admin\Block;

use App\Http\Requests\Admin\Block\CreateBlockRequest;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use App\Interfaces\Admin\BlockRepositoryInterface;

class CreateBlockController
{
    public function __construct(private readonly BlockRepositoryInterface $blockRepositoryInterface)
    {}

    public function __invoke(CreateBlockRequest $request): JsonResponse
    {
        try {
            $data = $this->getBlockData($request);
            $block = $this->blockRepositoryInterface->createBlock(
                $data['name'], 
                $data['hospital_id'],
                $data['floor_number'],
                $data['capacity']
            );

            return ApiResponseClass::sendResponse($block, trans('messages.admin.block_created'), Response::HTTP_CREATED, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getBlockData(CreateBlockRequest $request): array
    {
        return [
            'name' => $request->input('name'),
            'hospital_id' => $request->input('hospital_id'),
            'floor_number' => $request->input('floor_number'),
            'capacity' => $request->input('capacity'),
        ];
    }
}