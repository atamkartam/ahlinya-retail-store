<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'name',
        'phone_number',
        'address',
        'rt',
        'rw',
        'city',
        'province',
        'type',
        'monthly_fee',
        'late_payment_count'
    ];
}