<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Client extends BaseModel
{
    protected $table = "clients";

    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'city',
        'state',
        'zip',
        'country',
    ];
}
