<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
namespace App\Services;
use App\Contracts\EmailTaskAnalyzerInterface;
use App\Models\IncomingEmail;
use App\Models\AiEvaluation;
use App\Models\TaskDraft;

class AIAnalysisService {

    public function __construct(
            protected EmailTaskAnalyzerInterface $ai
    ) {
        
    }

    public function analyze(
            IncomingEmail $email
    ): TaskDraft {

        try {

            $result = $this->ai->analyze($email);

            AiEvaluation::create([
                'incoming_email_id' => $email->id,
                'provider' => 'fake-ai',
                'prompt' => 'mock prompt',
                'response' => json_encode($result),
                'success' => true,
            ]);

            return TaskDraft::create([
                        'incoming_email_id' => $email->id,
                        ...$result,
                        'status' => 'pending',
            ]);
        } catch (Throwable $e) {

            AiEvaluation::create([
                'incoming_email_id' => $email->id,
                'provider' => 'fake-ai',
                'prompt' => 'mock prompt',
                'success' => false,
                'error' => $e->getMessage(),
            ]);

            $email->update([
                'processing_status' => 'failed'
            ]);

            throw $e;
        }
    }
}
