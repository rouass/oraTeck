<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'document_type' => $this->document_type,
            'medical_record_id' => $this->medical_record_id,
            'department_id' => $this->department_id,
            'created_at' => $this->created_at,
            'created_by' => $this->whenLoaded('createdByUser', function() {
                return [
                    'id' => $this->createdByUser->id,
                    'name' => $this->createdByUser->user->first_name . ' ' . $this->createdByUser->user->last_name
                ];
            }),
            'updated_at' => $this->updated_at,
            'has_file' => !empty($this->file_path),
            'report' => $this->when($this->document_type === config('constants.document_types.report'), function() {
                return $this->report;
            }),
            'exam' => $this->when($this->document_type === config('constants.document_types.exam'), function() {
                return $this->exam;
            }),
            'department' => $this->whenLoaded('department', function() {
                return [
                    'id' => $this->department->id,
                    'name' => $this->department->name
                ];
            })
        ];
    }
}