<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Institute extends Model
{
    use HasFactory;
    protected $table = 'institute';
    protected $primaryKey = 'institute_id';
    protected $fillable = [
        'institute_id',
        'logo',
        'institute_name',
        'address',
        'register_number',
        'telephone',
        'email',
        'website'
    ];

    public function instituteLogin() : HasOne
    {
        return $this->hasOne(InstituteLogin::class);
    }

    public function courses() : HasMany
    {
        return $this->hasMany(Courses::class);
    }

    public function advertisement() : HasMany
    {
        return $this->hasMany(Advertisement::class);
    }

    public function payment() : HasOne
    {
        return $this->hasOne(Payment::class);
    }

    public function message() : HasMany
    {
        return $this->hasMany(Message::class);
    }
}
