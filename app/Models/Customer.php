<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'address',
        'city',
        'phone',
        'postbox',
        'region',
        'company',
        'contact_email',
    ];
}
