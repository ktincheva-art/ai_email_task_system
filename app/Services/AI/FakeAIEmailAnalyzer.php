<?php

/* 
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
namespace App\Services\AI;
use App\Contracts\EmailTaskAnalyzerInterface;
use App\Models\IncomingEmail;

class FakeAIEmailAnalyzer implements EmailTaskAnalyzerInterface {

    public function analyze(
            IncomingEmail $email
    ): array {
        return ['type' => 'bug',
            'title' => 'Generated task title',
            'summary' => 'Generated summary',
            'priority' => 'medium',
            'suggested_project' => 'Website',
            'suggested_team' => 'Backend',
            'confidence' => 0.75,
            'missing_information' => ['Missing browser version'],
            'suggested_next_action' => 'Ask customer for screenshots',
        ];
    }
}
