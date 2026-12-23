<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CV extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'job_id',
        'phone',
        'resume',
        'cer1',
        'cer2',
        'status'
        
    ];

}
