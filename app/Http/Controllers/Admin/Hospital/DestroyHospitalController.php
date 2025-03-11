<?php
namespace App\Http\Controllers\Admin\Hospital;
use App\Services\Admin\HospitalService;
use App\Classes\ApiResponseClass;
use App\Exceptions\InvalidCredentialsException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException; 
use App\Interfaces\Admin\HospitalRepositoryInterface;

class DestroyHospitalController
{
    protected $hospitalService;
    
    public function __construct(HospitalRepositoryInterface $hospitalRepositoryInterface)
    {
        $this->hospitalRepositoryInterface = $hospitalRepositoryInterface;
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $this->hospitalRepositoryInterface->delete($id);
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_deleted'), Response::HTTP_OK, true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_delete_failed'), Response::HTTP_BAD_REQUEST, false);
        }
    }
}