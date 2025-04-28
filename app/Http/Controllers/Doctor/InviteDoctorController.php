<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\DoctorCreateRequest;
use App\Classes\ApiResponseClass;
use App\Services\DoctorService;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class InviteDoctorController extends Controller
{
    public function __construct(private readonly DoctorService $doctorService) {}

    public function __invoke(DoctorCreateRequest $request): JsonResponse
    {
        try {
            $doctor = $this->doctorService->createDoctor($request->input('first_name'),$request->input('last_name'),$request->input('email'),$request->input('date_of_birth'),$request->input('phone_number'),$request->input('speciality'),$request->file('cin_document'),$request->file('contract_document'),$request->input('contract_type'));

            return ApiResponseClass::sendResponse($doctor,trans('messages.admin.doctor_created'),Response::HTTP_CREATED,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
