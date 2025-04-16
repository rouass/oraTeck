<?php

namespace App\Http\Controllers\Admin\Department;

use App\Http\Controllers\Controller;
use App\Repositories\Admin\DepartmentRepository;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ListDepartmentsByBlockController extends Controller
{
    protected $departmentRepository;

    public function __construct(DepartmentRepository $departmentRepository)
    {
        $this->departmentRepository = $departmentRepository;
    }

    public function __invoke(Request $request): JsonResponse
    {
        $blockId = $request->query('blockId');
        if (!$blockId) {
            return response()->json([
                'success' => false,
                'message' => 'Block ID is required'
            ], Response::HTTP_BAD_REQUEST);
        }

        $perPage = $request->query('per_page', 10);
        $page = $request->query('page', 1);
        $search = $request->query('search');
        $sortField = $request->query('sort_field', 'id');
        $sortDirection = $request->query('sort_direction', 'desc');

        $departments = $this->departmentRepository->getDepartmentsByBlockId(
            $blockId,
            $search,
            $perPage,
            $page,
            $sortField,
            $sortDirection
        );

        return response()->json([
            'success' => true,
            'data' => $departments,
            'message' => 'messages.admin.department_list'
        ], Response::HTTP_OK);
    }
}