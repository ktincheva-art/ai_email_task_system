<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IncomingEmail extends Model
{
    protected $fillable = [
        'from_email',
        'subject',
        'body',
        'hash',
        'processing_status',
    ];
}
