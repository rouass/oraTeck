<?php

namespace App\Http\Controllers\Doctor;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;
use App\Http\Requests\Document\ListDocumentRequest;
use App\Http\Resources\DocumentResource;
use App\Interfaces\Document\DocumentServiceInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

class ListDocumentController extends Controller
{
    public function __construct(private readonly DocumentServiceInterface $documentService) {}

    public function __invoke(ListDocumentRequest $request, int $patientId): JsonResponse
    {
        try {
            $doctorId = getAuthenticatedUser('api')->doctor->id;

            $filters = $this->getFilters($request);

            $result = $this->documentService->getDocuments($patientId,$doctorId,'doctor',$filters['type'],$filters['per_page']);

            return ApiResponseClass::sendResponse(DocumentResource::collection($result['data']),$result['message'],Response::HTTP_OK,true);
        } catch (AuthorizationException $e) {
            return ApiResponseClass::sendResponse(null, $e->getMessage(), Response::HTTP_FORBIDDEN, false);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, $e->getMessage(), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }

    protected function getFilters(ListDocumentRequest $request): array
    {
        return [
            'type'     => $request->input('type'),
            'per_page' => $request->input('per_page', config('constants.per_page_default'))
        ];
    }
}
