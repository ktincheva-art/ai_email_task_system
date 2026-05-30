<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class IncomingEmailApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_task_draft_from_email(): void
    {
        $payload = [
            'from' => 'client@test.com',
            'subject' => 'Checkout bug',
            'body' => 'Checkout crashes when submitting payment',
        ];

        $response = $this->postJson(
            '/api/incoming-emails',
            $payload
        );

        $response
            ->assertCreated()
            ->assertJsonStructure([
                'email_id',
                'task_draft_id',
                'status',
            ]);

        $this->assertDatabaseHas('incoming_emails', [
            'from_email' => 'client@test.com',
            'subject' => 'Checkout bug',
        ]);

        $this->assertDatabaseHas('task_drafts', [
            'type' => 'bug',
            'status' => 'pending',
        ]);
    }

    public function test_duplicate_email_is_rejected(): void
    {
        $payload = [
            'from' => 'client@test.com',
            'subject' => 'Checkout bug',
            'body' => 'Checkout crashes',
        ];

        $this->postJson('/api/incoming-emails', $payload);

        $response = $this->postJson(
            '/api/incoming-emails',
            $payload
        );

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'email',
            ]);
    }

    public function test_validation_requires_fields(): void
    {
        $response = $this->postJson(
            '/api/incoming-emails',
            []
        );

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'from',
                'subject',
                'body',
            ]);
    }

    public function test_invalid_email_is_rejected(): void
    {
        $response = $this->postJson(
            '/api/incoming-emails',
            [
                'from' => 'not-an-email',
                'subject' => 'Bug',
                'body' => 'Broken',
            ]
        );

        $response
            ->assertStatus(422)
            ->assertJsonValidationErrors([
                'from',
            ]);
    }
}