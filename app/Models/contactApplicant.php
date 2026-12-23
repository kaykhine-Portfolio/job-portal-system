<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class contactApplicant extends Model
{
    use HasFactory;
    protected $fillable = [
        'cv_id',
        'user_id',
        'message',
        'interview_date',
        'interview_time',
        'interview_location'
        
        
    ];

}
