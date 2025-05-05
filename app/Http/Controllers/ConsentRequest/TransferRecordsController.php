<?php

namespace App\Http\Controllers\ConsentRequest;

use App\Http\Requests\ConsentRequest\TransferRecordsRequest;
use App\Classes\ApiResponseClass;
use App\Services\TransferRecordService;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;

class TransferRecordsController
{
    public function __construct(private readonly TransferRecordService $transferRecordService)
    {}

    public function __invoke(TransferRecordsRequest $request, int $patientId): JsonResponse
    {
        try {
            $data = $this->getRequestData($request);
            $departmentId  = getAuthenticatedUser('api')->assistant->department->id;

            $result = $this->transferRecordService->transferPatientRecords($patientId,$data['hospital_id'],$data['access_key'],$departmentId);

            return ApiResponseClass::sendResponse($result,trans('messages.patient.records_transferred'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            Log::error($e);
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getRequestData(TransferRecordsRequest $request): array
    {
        return [
            'hospital_id'  => $request->input('hospital_id'),
            'access_key'    => $request->input('access_key'),
            'department_id' => $request->input('department_id'),
        ];
    }
}
