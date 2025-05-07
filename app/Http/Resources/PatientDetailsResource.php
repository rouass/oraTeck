<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PatientDetailsResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'user' => [
                'id' => $this->user->id,
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
                'email' => $this->user->email,
                'phone_number' => $this->user->phone_number,
                'date_of_birth' => $this->user->date_of_birth,
                'full_name' => $this->user->getFullName(),
            ],
            'gender' => $this->gender,
            'blood_group' => $this->blood_group,
            'medical_record_id' => $this->medical_record_id,
            'access_key' => $this->access_key,
            'emergency_contact' => [
                'name' => $this->emergency_contact_name,
                'phone' => $this->emergency_contact_phone,
            ],
            'hospitals' => $this->hospitals->map(function ($hospital) {
                return [
                    'id' => $hospital->id,
                    'name' => $hospital->name,
                ];
            }),
            'departments' => $this->departments->map(function ($department) {
                return [
                    'id' => $department->id,
                    'name' => $department->name,
                ];
            }),
            'allergies' => $this->allergies->map(function ($allergy) {
                return [
                    'id' => $allergy->id,
                    'name' => $allergy->name,
                    'document_path' => $allergy->pivot->document_path,
                ];
            }),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}