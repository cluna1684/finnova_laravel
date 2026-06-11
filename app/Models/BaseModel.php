<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model as Eloquent;
use MongoDB\Laravel\Eloquent\Model as MongoModel;

if (config('database.default') === 'mongodb') {
    abstract class BaseModel extends MongoModel {}
} else {
    abstract class BaseModel extends Eloquent {}
}