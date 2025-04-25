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
                'first_name' => $this->user->first_name,
                'last_name' => $this->user->last_name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
            ],
            'gender' => $this->gender,
            'blood_group' => $this->blood_group,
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
        ];
    }
}