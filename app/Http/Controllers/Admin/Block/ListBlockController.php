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
            $blocks = $this->blockRepositoryInterface->getAllPaginatedBlocks($filters['search'], $filters['per_page'], $filters['page'], $filters['sort_field'], $filters['sort_direction']);
            return ApiResponseClass::sendResponse($blocks,trans('messages.admin.block_list'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(ListBlockRequest $request): array
    {
        return [
            'search'         => $request->input('search'),
            'per_page'       => $request->input('per_page', config('constants.per_page_default')),
            'page'           => $request->input('page', config('constants.page_default')),
            'sort_field'     => $request->input('sort_field',config('constants.block_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}