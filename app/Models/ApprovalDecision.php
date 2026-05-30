<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ApprovalDecision extends Model
{
    protected $fillable = [
        'task_draft_id',
        'decision',
        'note',
    ];
}
