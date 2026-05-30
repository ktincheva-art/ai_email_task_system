<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\TaskDraft;
use App\Services\ApprovalWorkflowService; 

class TaskDraftController extends Controller
{
    // GET /api/task-drafts/{taskDraft}
    public function show(TaskDraft $taskDraft)
    {
        return response()->json($taskDraft);
    }

    // POST /api/task-drafts/{taskDraft}/approve
    public function approve(
        Request $request,
        TaskDraft $taskDraft,
        ApprovalWorkflowService $service
    ) {
        $service->approve(
            $taskDraft,
            $request->input('operator_note')
        );

        return response()->json([
            'status' => 'approved'
        ]);
    }

    // POST /api/task-drafts/{taskDraft}/reject
    public function reject(
        Request $request,
        TaskDraft $taskDraft,
        ApprovalWorkflowService $service
    ) {
        $service->reject(
            $taskDraft,
            $request->input('reason')
        );

        return response()->json([
            'status' => 'rejected'
        ]);
    }

    // POST /api/task-drafts/{taskDraft}/override
    public function override(
        Request $request,
        TaskDraft $taskDraft,
        ApprovalWorkflowService $service
    ) {
        $service->override(
            $taskDraft,
            $request->only([
                'title',
                'summary',
                'priority',
                'type',
            ]),
            $request->input('reason')
        );

        return response()->json([
            'status' => 'overridden'
        ]);
    }
}
