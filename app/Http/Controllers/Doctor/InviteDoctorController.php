<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Doctor\DoctorCreateRequest;
use App\Services\DoctorService;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class InviteDoctorController extends Controller
{
    public function __construct(private readonly DoctorService $doctorService)
    {
    }

    public function __invoke(DoctorCreateRequest $request)
    {
        try {
            $data = $this->extractRequestData($request);
            $doctor = $this->doctorService->createDoctor($data['first_name'],$data['last_name'],$data['email'],$data['date_of_birth'],$data['phone_number'],$data['speciality'],);

            return ApiResponseClass::sendResponse($doctor,trans('messages.admin.doctor_created'),Response::HTTP_CREATED,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    private function extractRequestData(DoctorCreateRequest $request): array
    {
        return [
            'first_name'    => $request->input('first_name'),
            'last_name'     => $request->input('last_name'),
            'email'         => $request->input('email'),
            'date_of_birth' => $request->input('date_of_birth'),
            'phone_number'  => $request->input('phone_number'),
            'speciality'    => $request->input('speciality'),
        ];
    }
}