<?php

namespace App\Repositories;

use App\Interfaces\TransferRecordRepositoryInterface;
use App\Models\Patient;
use App\Models\Hospital;
use App\Models\AccessLog;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class TransferRecordRepository implements TransferRecordRepositoryInterface
{
    public function transferRecords(int $patientId, int $hospitalId, ?int $departmentId = null): bool
    {
        $patient = Patient::findOrFail($patientId);
        $userId = Auth::id();
        $doctorId = null;
        $assistantId = null;
        
        if (Auth::user()) {
            if (Auth::user()->role === 'assistant') {
                $assistantId = Auth::user()->assistant->id;
            }
        }
        
        if (!$patient->hospitals()->where('hospital_id', $hospitalId)->exists()) {
            DB::table('hospital_patient')->insert(['hospital_id' => $hospitalId,'patient_id' => $patientId,]);
            
            $hospital = Hospital::find($hospitalId);
            $logDepartmentId = $departmentId;
            
            if (!$logDepartmentId && $hospital && $hospital->departments()->count() > 0) {
                $logDepartmentId = $hospital->departments()->first()->id;
            }
            
            AccessLog::create([
                'user_id' => $userId,
                'patient_id' => $patientId,
                'hospital_id' => $hospitalId,
                'department_id' => $logDepartmentId,
                'doctor_id' => $doctorId,
                'assistant_id' => $assistantId,
                'action' => 'transfer',
                'resource_type' => 'medical_record',
                'resource_id' => $patientId,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        }
        
        return true;
    }

    public function getTransferHistory(int $patientId): Collection
    {
        return AccessLog::where('patient_id', $patientId)
            ->where('resource_type', 'record_transfer')
            ->orderBy('created_at', 'desc')
            ->get();
    }

    public function validateRecordTransfer(int $patientId, int $hospitalId): bool
    {
        $patient = Patient::findOrFail($patientId);
        $hospitalExists = Hospital::where('id', $hospitalId)->exists();
        
        return $hospitalExists;
    }
}