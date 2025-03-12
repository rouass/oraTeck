<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [ 'content', 'diagnostic', 'period', 'consultation_date', 'document_id', 'doctor_id'];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }
    
    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

}