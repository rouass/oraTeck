<?php

namespace App\Http\Controllers\Admin\Block;

use App\Http\Requests\Admin\Block\ListBlockRequest;
use App\Interfaces\Admin\BlockRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;

class ListBlockController
{
    public function __construct(private readonly BlockRepositoryInterface $blockRepositoryInterface)
    {
    }

    public function __invoke(ListBlockRequest $request): JsonResponse
    {
        try {
            $filters = $this->getFilters($request);
            $blocks = $this->blockRepositoryInterface->getAllBlocks($filters, $filters['per_page']);
            return ApiResponseClass::sendResponse(
                $blocks,
                trans('messages.admin.block_list'),
                Response::HTTP_OK,
                true
            );
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(ListBlockRequest $request): array
    {
        return [
            'name'        => $request->input('name'),
            'hospital_id' => $request->input('hospital_id'),
            'per_page'    => $request->input('per_page', config('constants.hospital_per_page_default')),
        ];
    }
}