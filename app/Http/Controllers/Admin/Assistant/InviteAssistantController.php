<?php

namespace App\Http\Controllers\Admin\Assistant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Assistant\AssistantCreateRequest;
use App\Interfaces\Admin\AssistantRepositoryInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Validation\ValidationException;
use App\Services\Admin\AssistantService;

class InviteAssistantController extends Controller
{
    public function __construct(private readonly AssistantService $assistantService)
    {
    }

    public function __invoke(AssistantCreateRequest $request)
    {try {
        $assistant = $this->assistantService->createAssistant(
            $request->input('first_name'),
            $request->input('last_name'),
            $request->input('email'),
            $request->input('date_of_birth'),
            $request->input('phone_number'),
            $request->input('department_id')
        );

            return ApiResponseClass::sendResponse($assistant,trans('messages.admin.assistant_created'),Response::HTTP_CREATED,true);
        } catch (ValidationException $e) {
            return ApiResponseClass::sendResponse([$e->errors()],trans('messages.validation_errors'),Response::HTTP_UNPROCESSABLE_ENTITY,false);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, trans('messages.error_occurred'));
        }
    }
}