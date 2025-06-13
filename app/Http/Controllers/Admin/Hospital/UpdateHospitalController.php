<?php

namespace App\Http\Controllers\Admin\Hospital;

use App\Http\Requests\Admin\Hospital\UpdateHospitalRequest;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use App\Classes\ApiResponseClass;
use App\Interfaces\Admin\HospitalRepositoryInterface;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UpdateHospitalController
{
    public function __construct(private readonly HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
    }

    public function __invoke(UpdateHospitalRequest $request, int $id): JsonResponse
    {
        try {
            $data = $this->getHospitalData($request);

            $hospital = $this->hospitalRepositoryInterface->update($id,$data['name'],$data['address'],$data['city'],$data['state'],$data['postal_code'],$data['country'],$data['email'],$data['phone_number'],$data['website'],$data['bed_capacity'],);

            return ApiResponseClass::sendResponse($hospital,trans('messages.admin.hospital_updated'),Response::HTTP_OK,true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null,trans('messages.admin.hospital_not_found'),Response::HTTP_NOT_FOUND,false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.admin.error_occurred'));
        }
    }

    protected function getHospitalData(UpdateHospitalRequest $request): array
    {
        return [
            'name'               => $request->input('name'),
            'address'            => $request->input('address'),
            'city'               => $request->input('city'),
            'state'              => $request->input('state'),
            'postal_code'        => $request->input('postal_code'),
            'country'            => $request->input('country'),
            'email'              => $request->input('email'),
            'phone_number'       => $request->input('phone_number'),
            'website'            => $request->input('website'),
            'bed_capacity'       => $request->input('bed_capacity'),
        ];
    }
}
