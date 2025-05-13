<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class DocumentDetailResource extends JsonResource
{
    public function toArray($request)
    {
        $documentDetails = null;
        
        if ($this->document_type === 'exam' && $this->exam) {
            $documentDetails = [
                'type' => $this->exam->type,
                'result' => $this->exam->result,
                'notes' => $this->exam->notes,
                'doctor' => [
                    'id' => $this->exam->doctor->id,
                    'name' => $this->exam->doctor->user->first_name . ' ' . $this->exam->doctor->user->last_name
                ]
            ];
        } elseif ($this->document_type === 'report' && $this->report) {
            $documentDetails = [
                'content' => $this->report->content,
                'diagnostic' => $this->report->diagnostic,
                'period' => $this->report->period,
                'consultation_date' => $this->report->consultation_date->format('Y-m-d H:i:s'),
                'doctor' => [
                    'id' => $this->report->doctor->id,
                    'name' => $this->report->doctor->user->first_name . ' ' . $this->report->doctor->user->last_name
                ]
            ];
        }
        
        return [
            'id' => $this->id,
            'title' => $this->title,
            'document_type' => $this->document_type,
            'file_path' => $this->file_path,
            'created_at' => $this->created_at->format('Y-m-d H:i:s'),
            'created_by' => $this->whenLoaded('createdByUser', function() {
                return [
                    'id' => $this->createdByUser->id,
                    'name' => $this->createdByUser->user->first_name . ' ' . $this->createdByUser->user->last_name
                ];
            }),
            'department' => $this->whenLoaded('department', function() {
                return [
                    'id' => $this->department->id,
                    'name' => $this->department->name
                ];
            }),
            'details' => $documentDetails
        ];
    }
}