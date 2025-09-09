<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Courses extends Model
{
    use HasFactory;
    protected $table = 'courses';
    protected $primaryKey = 'course_id';
    protected $fillable = [
        'institute_id',
        'category_id',
        'study_level_id',
        'title',
        'requirements',
        'description',
        'university',
        'cost',
        'duration',
        'course_status'
    ];

    public function institute() : HasOne
    {
        return $this->hasOne(Institute::class);
    }
}
