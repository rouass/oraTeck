<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Notification\NotificationServiceInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class GetActiveRemindersController extends Controller
{

    public function __construct(private readonly NotificationServiceInterface $notificationService)
    {}

    public function __invoke(Request $request)
    {
        try {
            $patient = getAuthenticatedUser('api')->patient;

            if (!$patient) {
                return ApiResponseClass::sendResponse(null,trans('messages.patient.not_found'),Response::HTTP_NOT_FOUND,false);
            }

            $reminders = $this->notificationService->getActiveReminders($patient->id);

            return ApiResponseClass::sendResponse($reminders,trans('messages.reminder_retrieved'),Response::HTTP_OK,true);
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e);
        }
    }
}