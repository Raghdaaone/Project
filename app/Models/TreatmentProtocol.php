<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TreatmentProtocol extends Model
{
    protected $table = 'treatment_protocol';
public $timestamps = false;

    protected $fillable = [
        'medicine_id',
        'disease_id',
        'priority_level',
    ];

    public function disease()
    {
        return $this->belongsTo(Disease::class);
    }

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }
}