<?php

namespace App\Http\Controllers\Medication;

use App\Services\MedicationService;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class FindMedicationByNameController extends Controller
{
    public function __construct(private readonly MedicationService $service)
    {}

    public function __invoke(Request $request)
    {
        try {
            $name = $this->getName($request);

            $medication = $this->service->findByName($name);

            return ApiResponseClass::sendResponse($medication,trans('messages.medication.found'),Response::HTTP_OK,true);

        } catch (ModelNotFoundException $e) {
            return ApiResponseClass::sendResponse(null,trans('messages.medication.not_found'),Response::HTTP_NOT_FOUND,false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e,trans('messages.error_occurred'));
        }
    }

    protected function getName(Request $request): string
    {
        return (string) $request->query('name');
    }
}