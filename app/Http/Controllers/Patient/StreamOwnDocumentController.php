<?php
namespace App\Http\Controllers\Patient;

use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use App\Interfaces\Document\DocumentServiceInterface;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class StreamOwnDocumentController extends Controller
{
    private $documentService;
    
    public function __construct(DocumentServiceInterface $documentService)
    {
        $this->documentService = $documentService;
    }
    
    public function __invoke(Request $request, int $documentId)
    {
        try {
            $patientId = getAuthenticatedUser('api')->patient->id;
            
            return $this->documentService->streamDocument($documentId,$patientId,'patient');
            
        } catch (AuthorizationException $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),Response::HTTP_FORBIDDEN,false);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null,$e->getMessage(),Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}