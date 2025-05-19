<?php

namespace App\Http\Controllers\DepartmentDoctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentDoctor\CheckDoctorScheduleConflictsRequest;
use App\Interfaces\DoctorDepartmentRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Doctor;

class CheckDoctorScheduleConflictsController extends Controller
{
    public function __construct(private readonly DoctorDepartmentRepositoryInterface $repository)
    {}
    
    public function __invoke(CheckDoctorScheduleConflictsRequest $request, string $doctorId)
    {
        try {
            $departmentId = $request->input('department_id');
            $workingDays = $request->input('working_days');
            
            $conflicts = $this->repository->findScheduleConflicts($doctorId, $departmentId, $workingDays);
            
            $doctorSchedule = $this->repository->getDoctorSchedule($doctorId);
            
            return ApiResponseClass::sendResponse($conflicts, empty($conflicts)  ? trans('messages.doctor.no_schedule_conflicts')  : trans('messages.doctor.schedule_conflicts_found'), Response::HTTP_OK, empty($conflicts)
            );
            
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}