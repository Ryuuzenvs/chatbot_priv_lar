<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    //
protected $fillable = [
'bot_id',
'message',
'is_from_bot',
];
public function bot() {
    return $this->belongsTo(Bot::class);
}
}

