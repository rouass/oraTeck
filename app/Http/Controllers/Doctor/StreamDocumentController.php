<?php

namespace App\Http\Controllers\Doctor;

use App\Classes\ApiResponseClass;
use App\Http\Controllers\Controller;
use App\Interfaces\Document\DocumentServiceInterface;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Http\Request;

class StreamDocumentController extends Controller
{
    public function __construct(private readonly DocumentServiceInterface $documentService) {}

    public function __invoke(Request $request, int $documentId)
    {
        try {
            $doctorId = getAuthenticatedUser('api')->doctor->id;
            $userType = 'doctor';

            return $this->documentService->streamDocument($documentId,$doctorId,$userType);
        } catch (AuthorizationException $e) {
            return ApiResponseClass::sendResponse(null, $e->getMessage(), Response::HTTP_FORBIDDEN, false);
        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null, $e->getMessage(), Response::HTTP_NOT_FOUND, false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}
