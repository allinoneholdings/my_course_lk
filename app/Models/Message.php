<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Message extends Model
{
    use HasFactory;
    protected $table = 'message';
    protected $primaryKey = 'message_id';
    protected $fillable = [
        'institute_id',
        'course_id',
        'student_name',
        'student_address',
        'student_level',
        'student_phone',
        'student_email',
    ];

    public function institute() : HasOne
    {
        return $this->hasOne(Institute::class);
    }
}
