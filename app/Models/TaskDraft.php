<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TaskDraft extends Model
{
  protected $fillable = [
        'incoming_email_id',
        'type',
        'title',
        'summary',
        'priority',
        'suggested_project',
        'suggested_team',
        'confidence',
        'missing_information',
        'suggested_next_action',
        'status',
    ];

    protected $casts = [
        'missing_information' => 'array',
        'confidence' => 'float',
    ];
}
