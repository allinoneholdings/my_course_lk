<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Payment extends Model
{
    use HasFactory;
    protected $table = 'payment';
    protected $primaryKey = 'payment_id';
    protected $fillable = [
        'add_id',
        'method',
        'receipt',
        'pay_amount',
    ];

    public function institute() : HasOne
    {
        return $this->hasOne(Institute::class);
    }
}
