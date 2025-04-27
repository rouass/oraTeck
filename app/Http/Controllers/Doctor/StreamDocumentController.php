<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use App\Interfaces\DocumentViewInterface;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Classes\ApiResponseClass;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response;

class StreamDocumentController extends Controller 
{
    public function __construct(
        private readonly DocumentViewInterface $documentService
    ) {}
    
    public function __invoke(int $documentId): StreamedResponse
    {
        try {
            return $this->documentService->streamDocument($documentId);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, trans('messages.admin.block_not_found'), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}