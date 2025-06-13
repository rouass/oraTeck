<?php

namespace App\Http\Controllers\Notification;

use App\Http\Controllers\Controller;
use App\Models\Reminder;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReminderController extends Controller
{
    public function index(Request $request)
    {
        $patient = getAuthenticatedUser('api')->patient;
        
        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        $reminders = Reminder::forPatient($patient->id)
                           ->where('is_active', true)
                           ->where('scheduled_at', '>=', now()->timestamp)
                           ->with('reminderable')
                           ->orderBy('scheduled_at')
                           ->paginate(10);

        return response()->json($reminders);
    }

    public function toggleNotifications(Request $request)
    {
        $patient = getAuthenticatedUser('api')->patient;
        
        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        $enabled = $patient->toggleReminders($request->boolean('enabled'));
        
        return response()->json([
            'message' => 'Notification preferences updated',
            'enabled' => $enabled
        ]);
    }

    public function markAsRead(Request $request, Reminder $reminder)
    {
        $patient = getAuthenticatedUser('api')->patient;
        
        if ($reminder->patient_id !== $patient->id) {    
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $reminder->update(['is_active' => false]);
        
        return response()->json(['message' => 'Reminder marked as read']);
    }

    public function getNotificationSettings()
    {
        $patient = getAuthenticatedUser('api')->patient;
        
        if (!$patient) {
            return response()->json(['error' => 'Patient not found'], 404);
        }

        return response()->json([
            'reminders_enabled' => $patient->hasEnabledReminders(),
            'settings' => $patient->notificationSettings
        ]);
    }
}