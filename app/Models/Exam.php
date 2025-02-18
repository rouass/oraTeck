<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exam extends Model
{
    use HasFactory;

    protected $fillable = ['type', 'result' , 'date_examen'];

    public function document() {
        return $this->belongsTo(Document::class);
    }

    protected $casts = [
        'date_examen' => 'unsignedBigInteger',
        'created_at' => 'unsignedBigInteger',
        'updated_at' => 'unsignedBigInteger',
    ];
}
