<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
use App\Http\Controllers\Api\IncomingEmailController;
use App\Http\Controllers\Api\TaskDraftController;

Route::post('/incoming-emails', [IncomingEmailController::class, 'store']);
Route::get('/task-drafts/{taskDraft}', [TaskDraftController::class, 'show']);
Route::post('/task-drafts/{taskDraft}/approve', [TaskDraftController::class, 'approve']);
Route::post('/task-drafts/{taskDraft}/reject', [TaskDraftController::class, 'reject']);
Route::post('/task-drafts/{taskDraft}/override', [TaskDraftController::class, 'override']);
