<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Customer2 extends Model
{
    protected $table = 'customer2';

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
