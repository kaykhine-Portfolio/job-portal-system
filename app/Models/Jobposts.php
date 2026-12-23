<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jobposts extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'img',
        'title',
        'company',
        'location',
        'vacancy',
        'job_type',
        'description',
        'requirements',
        'salary',
        'deadline',
    ];
    
}
