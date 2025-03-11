<?php
namespace App\Http\Controllers\Admin\Hospital;
use App\Services\BaseService;
use App\Classes\ApiResponseClass;
use App\Exceptions\InvalidCredentialsException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException; 

class HospitalDestroyController
{
    protected $baseService;
    
    public function __construct(BaseService $baseService)
    {
        $this->baseService = $baseService;
    }

    public function __invoke($id): JsonResponse
    {
        try {
            $this->baseService->delete($id);
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_deleted'), Response::HTTP_OK, true);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.hospital_delete_failed'), Response::HTTP_BAD_REQUEST, false);
        }
    }

}