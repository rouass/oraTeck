<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Http\Resources\DocumentResource;
use App\Interfaces\Document\DocumentServiceInterface;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class ViewOwnDocumentController extends Controller
{
    
    public function __construct(private readonly DocumentServiceInterface $documentService)
    {}
    
    public function __invoke(Request $request, int $documentId): JsonResponse
    {
        try {
            $patientId = getAuthenticatedUser('api')->patient->id;
            
            $result = $this->documentService->getDocument($documentId,$patientId,'patient');
            
            return ApiResponseClass::sendResponse(new DocumentResource($result['data']),$result['message'],Response::HTTP_OK,true);
            
        } catch (AuthorizationException $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),Response::HTTP_FORBIDDEN,false);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}