<?php

namespace App\Http\Controllers\Admin\Department;

use App\Http\Requests\Admin\Department\ListDepartmentsByBlockRequest;
use App\Interfaces\Admin\DepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ListDepartmentsByBlockController
{
    public function __construct(private readonly DepartmentRepositoryInterface $departmentRepositoryInterface)
    {
    }

    public function __invoke(ListDepartmentsByBlockRequest $request): JsonResponse
    {
        try {
            $filters = $this->getFilters($request);
            
            $blockId = $request->route('blockId');
            $departments = $this->departmentRepositoryInterface->getDepartmentsByBlockId((int) $blockId,$filters['search'],$filters['per_page'],$filters['page'],$filters['sort_field'],$filters['sort_direction']);
            
            return ApiResponseClass::sendResponse( $departments, trans('messages.admin.department_list'), Response::HTTP_OK, true );
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(ListDepartmentsByBlockRequest $request): array
    {
        return [
            'search'         => $request->input('search'),
            'per_page'       => $request->input('per_page', config('constants.per_page_default')),
            'page'           => $request->input('page', config('constants.page_default')),
            'sort_field'     => $request->input('sort_field', config('constants.department_sort_fields.0')),
            'sort_direction' => $request->input('sort_direction', config('constants.sort_directions.0')),
        ];
    }
}