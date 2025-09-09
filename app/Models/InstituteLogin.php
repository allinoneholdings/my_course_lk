<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class InstituteLogin extends Model
{
    use HasFactory;
    protected $table = 'institute_login';
    protected $primaryKey = 'account_id';
    protected $fillable = [
        'institute_id',
        'institute_user_name',
        'password'
    ];

    public function institute() : HasOne
    {
        return $this->hasOne(Institute::class);
    }
}
