<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiEvaluation extends Model
{
    protected $fillable = [
        'incoming_email_id',
        'provider',
        'prompt',
        'response',
        'success',
        'error',
    ];

    protected $casts = [
        'success' => 'boolean',
    ];
}
