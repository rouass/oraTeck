<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\UpdateHospitalRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;
use App\Interfaces\Admin\HospitalRepositoryInterface;

class UpdateHospitalController
{
    public function __construct(private readonly HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
    }

    public function __invoke(UpdateHospitalRequest $request, $id): JsonResponse
    {
        try {
            $validatedData = $request->validated();

            $data = $this->prepareData($validatedData);

            $hospital = $this->hospitalRepositoryInterface->update($id, $data);

            return ApiResponseClass::sendResponse($hospital, trans('messages.admin.hospital_updated'), Response::HTTP_OK, true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }

    protected function prepareData(array $validatedData): array
    {
        return [
            'name'    => $validatedData['name'],
            'address' => $validatedData['address'],
            'email'   => $validatedData['email'],
        ];
    }
}