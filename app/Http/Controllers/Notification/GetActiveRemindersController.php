<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Interfaces\Notification\NotificationServiceInterface;
use App\Classes\ApiResponseClass;
use Symfony\Component\HttpFoundation\Response;

class GetActiveRemindersController extends Controller
{
    protected $notificationService;

    public function __construct(NotificationServiceInterface $notificationService)
    {
        $this->notificationService = $notificationService;
    }

    public function __invoke(Request $request)
    {
        try {
            $patient = getAuthenticatedUser('api')->patient;

            if (!$patient) {
                return ApiResponseClass::sendResponse(
                    null,
                    'Patient profile not found',
                    Response::HTTP_NOT_FOUND,
                    false
                );
            }

            $reminders = $this->notificationService->getActiveReminders($patient->id);

            return ApiResponseClass::sendResponse(
                $reminders,
                'Active reminders retrieved successfully',
                Response::HTTP_OK,
                true
            );
        } catch (\Exception $e) {
            return ApiResponseClass::throwError($e, 'Failed to retrieve active reminders');
        }
    }
}