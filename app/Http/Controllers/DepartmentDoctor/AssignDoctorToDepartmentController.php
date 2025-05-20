<?php 

namespace App\Http\Controllers\DepartmentDoctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\DepartmentDoctor\AssignDepartmentRequest;
use App\Services\DoctorDepartmentService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;

class AssignDoctorToDepartmentController extends Controller {
    public function __construct(private readonly DoctorDepartmentService $service)
    {}
    
    public function __invoke(AssignDepartmentRequest $request, string $doctorId, string $departmentId)
    {
        try {
            $data = $this->extractRequestData($request);
            
            $result = $this->service->assignDepartment($doctorId, $departmentId, $data['is_active'],$data['working_days'] );
            
            return ApiResponseClass::sendResponse($result,trans('messages.doctor.department_assigned'),Response::HTTP_CREATED,true);

        } catch (\Exception $e) {
            $errorMessage = $e->getMessage();
            $decodedMessage = json_decode($errorMessage, true);

            if (is_array($decodedMessage)) {
                return ApiResponseClass::sendResponse(
                    [
                        'conflicts' => $decodedMessage,
                        'doctor_id' => $doctorId,
                        'department_id' => $departmentId
                    ],
                    trans('messages.doctor.schedule_conflicts_found'),
                    Response::HTTP_CONFLICT,
                    false
                );
            }
            
            Log::error($e);
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
    
    private function extractRequestData(AssignDepartmentRequest $request): array
    {
        return [
            'is_active' => $request->input('is_active'),
            'working_days' => $request->input('working_days')
        ];
    }
}