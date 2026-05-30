<?php

/*
 * Click nbfs://nbhost/SystemFileSystem/Templates/Licenses/license-default.txt to change this license
 * Click nbfs://nbhost/SystemFileSystem/Templates/Scripting/EmptyPHP.php to edit this template
 */
namespace App\Services;

use App\Models\IncomingEmail;
use Illuminate\Validation\ValidationException;

class EmailIngestionService {

    public function ingest(array $data): array {
        $hash = sha1($data['from'] . $data['subject'] . $data['body']);
        if (IncomingEmail::where('hash', $hash)->exists()) {
            throw ValidationException::withMessages(['email' => 'Duplicate email detected']);
        } $email = IncomingEmail::create(['from_email' => $data['from'], 'subject' => $data['subject'], 'body' => $data['body'], 'hash' => $hash,]);
        $draft = app(AIAnalysisService::class)->analyze($email);
        return [
            'email_id' => $email->id, 
            'task_draft_id' => $draft->id, 
            'status' => 'pending_review',];
    }
}
