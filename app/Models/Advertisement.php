<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Advertisement extends Model
{
    use HasFactory;
    protected $table = 'advertisment';
    protected $primaryKey = 'add_id';
    protected $fillable = [
        'create_type',
        'bublish_area',
        'institute_id',
        'image',
        'description',
        'amount',
    ];

    public function institute() : HasOne
    {
        return $this->hasOne(Institute::class);
    }
}
