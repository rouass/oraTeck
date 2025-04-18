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
                    'id'   => $department->block->id,
                    'name' => $department->block->name,
                ],
                'hospital' => [
                    'id'      => $department->block->hospital->id,
                    'name'    => $department->block->hospital->name,
                    'address' => $department->block->hospital->address,
                    'email'   => $department->block->hospital->email,
                ]
            ];

            return response()->json($responseData);
}
}