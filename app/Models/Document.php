<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Document extends BaseModel
{
    protected $table = "documents";

    protected $fillable = [
        'name',
        'description',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'client_type',
        'client_id',
    ];
}
