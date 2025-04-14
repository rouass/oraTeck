<?php

namespace App\Http\Controllers\Admin\Department;

use App\Http\Controllers\Controller;
use App\Services\Admin\DepartmentService;
use Illuminate\Http\Request;

class GetDepartmentDetailedController extends Controller
{
    protected DepartmentService $departmentService;

    public function __construct(DepartmentService $departmentService)
    {
        $this->departmentService = $departmentService;
    }

    public function __invoke($id)
    {
            $department = $this->departmentService->getDepartmentDetails((int)$id);
            
            $responseData = [
                'id' => $department->id,
                'name' => $department->name,
                'block' => [
                    'id'   => $department->block->id ?? null,
                    'name' => $department->block->name ?? null,
                ],
                'hospital' => [
                    'id'      => $department->block->hospital->id ?? null,
                    'name'    => $department->block->hospital->name ?? null,
                    'address' => $department->block->hospital->address ?? null,
                    'email'   => $department->block->hospital->email ?? null,
                ]
            ];

            return response()->json($responseData);
}
}