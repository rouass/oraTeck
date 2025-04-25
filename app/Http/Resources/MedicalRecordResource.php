<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class MedicalRecordResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'description_summarization' => $this->description_summarization,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'created_by' => $this->whenLoaded('createdByDoctor', function() {
                return [
                    'id' => $this->createdByDoctor->id,
                    'name' => $this->createdByDoctor->user->first_name . ' ' . $this->createdByDoctor->user->last_name
                ];
            }),
            'last_updated_by' => $this->whenLoaded('lastUpdatedByDoctor', function() {
                return [
                    'id' => $this->lastUpdatedByDoctor->id,
                    'name' => $this->lastUpdatedByDoctor->user->first_name . ' ' . $this->lastUpdatedByDoctor->user->last_name
                ];
            })
        ];
    }
}