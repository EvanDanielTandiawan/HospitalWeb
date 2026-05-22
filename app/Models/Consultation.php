<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Member;
use App\Models\Doctor;
use App\Models\Service;

class Consultation extends Model
{
    use HasFactory;
     protected $fillable = [
        'member_id',
        'doctor_id', 
        'service_id',
        'schedule',
        'status',
        'notes'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
