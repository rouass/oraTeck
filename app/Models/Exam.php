<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{   
    protected $fillable = ['type', 'result' , 'date_examen'];

    public function document()
    {
        return $this->belongsTo(Document::class);
    }

}