<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bot extends Model
{
    //
protected $fillable = [
'name',
'avatar',
'type',
'source_url',
'api_key',
'system_prompt'
];
}
