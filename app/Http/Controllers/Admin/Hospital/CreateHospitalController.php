<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\CreateHospitalRequest;
use App\Services\Admin\HospitalService;
use Illuminate\Http\JsonResponse;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use App\Interfaces\Admin\HospitalRepositoryInterface;

class CreateHospitalController
{
    public function __construct(private readonly HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
    }

    public function __invoke(CreateHospitalRequest $request): JsonResponse
    {
        try {
            $data = $this->getHospitalData($request);

            $hospital = $this->hospitalRepositoryInterface->create($data['name'],$data['address'],$data['email']);

            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_created'), Response::HTTP_CREATED, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getHospitalData(CreateHospitalRequest $request): array
    {
        return [
            'name'    => $request->input('name'),
            'address' => $request->input('address'),
            'email'   => $request->input('email'),
        ];
    }
}