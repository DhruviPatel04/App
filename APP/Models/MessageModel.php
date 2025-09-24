<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class MessageModel extends Model
{
    protected $fillable = [
        'sender_name',
        'message_content',
        'sender_email',
        'sender_phone',
        'read_timestamp',
        'attachment',
        'subject_title'
    ];
}
