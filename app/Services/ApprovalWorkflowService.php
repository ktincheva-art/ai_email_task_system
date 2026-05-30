<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */

namespace App\Services;

use App\Models\TaskDraft;
use App\Models\ApprovalDecision;
use Illuminate\Validation\ValidationException;

class ApprovalWorkflowService {

    public function approve(
            TaskDraft $draft,
            ?string $note
    ): void {

        if ($draft->status !== 'pending') {
            throw ValidationException::withMessages([
                        'status' => 'Draft already finalized'
            ]);
        }

        $draft->update([
            'status' => 'approved'
        ]);

        ApprovalDecision::create([
            'task_draft_id' => $draft->id,
            'decision' => 'approved',
            'note' => $note,
        ]);
    }

    public function reject(
            TaskDraft $draft,
            string $reason
    ): void {

        if ($draft->status !== 'pending') {
            throw ValidationException::withMessages([
                        'status' => 'Draft already finalized'
            ]);
        }

        $draft->update([
            'status' => 'rejected'
        ]);

        ApprovalDecision::create([
            'task_draft_id' => $draft->id,
            'decision' => 'rejected',
            'note' => $reason,
        ]);
    }

    public function override(
            TaskDraft $draft,
            array $fields,
            string $reason
    ): void {

        if ($draft->status !== 'pending') {
            throw ValidationException::withMessages([
                        'status' => 'Draft already finalized'
            ]);
        }

        $draft->update([
            ...$fields,
            'status' => 'overridden',
        ]);

        ApprovalDecision::create([
            'task_draft_id' => $draft->id,
            'decision' => 'overridden',
            'note' => $reason,
        ]);
    }
}
