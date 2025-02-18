<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;
    protected $fillable = [ 'content', 'diagnostic', 'period', 'consultation_date'];
    protected $casts = [
        'consultation_date' => 'timestamp',
        'created_at' => 'bigInteger',
        'updated_at' => 'bigInteger',
    ];
    public function document() {
        return $this->belongsTo(Document::class);
    }
}
