ZETA

# AI Email Task Draft System

## Overview

This project provides a Laravel-based backend API that converts incoming client emails into structured task drafts.

The goal is to help internal PMs and operators process project-related communication more efficiently while keeping a human in the approval loop.

The system does not automatically create final tasks. Instead, it generates AI-assisted task drafts that must be reviewed, approved, rejected, or overridden by an operator.

---

# Architecture

The application follows a layered architecture:

```text
API Request
    ↓
Controller
    ↓
Form Request Validation
    ↓
Service Layer
    ↓
AI Abstraction
    ↓
Database Models
    ↓
Database
```

### Main Components

#### IncomingEmailController

Receives incoming email payloads and delegates processing to the service layer.

#### EmailIngestionService

Responsible for:

* Duplicate detection
* Email persistence
* Triggering AI analysis
* Creating task drafts

#### AIAnalysisService

Coordinates AI processing and draft generation.

Responsibilities:

* Execute AI evaluation
* Store AI evaluation history
* Create task drafts
* Handle AI failures

#### ApprovalWorkflowService

Handles human review workflow.

Responsibilities:

* Approve draft
* Reject draft
* Override draft
* Prevent duplicate approvals

#### EmailTaskAnalyzerInterface

Abstraction layer for AI providers.

This allows replacing the current fake implementation with:

* OpenAI
* Claude
* Gemini
* Local LLMs
* Any future provider

without modifying controllers or business logic.

---

# Data Model

## incoming_emails

Stores raw email submissions.

| Field             | Description              |
| ----------------- | ------------------------ |
| id                | Primary key              |
| from_email        | Sender email             |
| subject           | Email subject            |
| body              | Email content            |
| hash              | Duplicate detection hash |
| processing_status | Processing state         |
| created_at        | Timestamp                |

---

## task_drafts

Stores AI-generated task suggestions.

| Field                 | Description                             |
| --------------------- | --------------------------------------- |
| id                    | Primary key                             |
| incoming_email_id     | Related email                           |
| type                  | bug, feature, question                  |
| title                 | Suggested title                         |
| summary               | Suggested summary                       |
| priority              | Suggested priority                      |
| suggested_project     | Suggested project                       |
| suggested_team        | Suggested team                          |
| confidence            | AI confidence score                     |
| missing_information   | Missing details                         |
| suggested_next_action | Next recommended action                 |
| status                | pending, approved, rejected, overridden |

---

## ai_evaluations

Stores AI requests and responses.

| Field             | Description       |
| ----------------- | ----------------- |
| id                | Primary key       |
| incoming_email_id | Related email     |
| provider          | AI provider       |
| prompt            | Prompt sent       |
| response          | Response received |
| success           | Success flag      |
| error             | Error message     |

---

## approval_decisions

Stores human decisions.

| Field         | Description                    |
| ------------- | ------------------------------ |
| id            | Primary key                    |
| task_draft_id | Related draft                  |
| decision      | approved, rejected, overridden |
| note          | Operator note                  |
| created_at    | Timestamp                      |

---

## audit_logs

Stores system audit history.

| Field          | Description   |
| -------------- | ------------- |
| id             | Primary key   |
| event          | Event name    |
| auditable_type | Model type    |
| auditable_id   | Model id      |
| payload        | Event details |
| created_at     | Timestamp     |

---

# API Endpoints

## Create Incoming Email

```http
POST /api/incoming-emails
```

Request:

```json
{
    "from": "client@test.com",
    "subject": "Checkout bug",
    "body": "Checkout crashes when submitting payment."
}
```

Response:

```json
{
    "email_id": 1,
    "task_draft_id": 1,
    "status": "pending_review"
}
```

---

## Get Task Draft

```http
GET /api/task-drafts/{id}
```

---

## Approve Draft

```http
POST /api/task-drafts/{id}/approve
```

Request:

```json
{
    "operator_note": "Looks correct"
}
```

---

## Reject Draft

```http
POST /api/task-drafts/{id}/reject
```

Request:

```json
{
    "reason": "Insufficient information"
}
```

---

## Override Draft

```http
POST /api/task-drafts/{id}/override
```

Request:

```json
{
    "title": "Critical checkout bug",
    "priority": "high",
    "reason": "Escalated by client"
}
```

---

# AI Abstraction

The system uses an interface-based design.

```php
interface EmailTaskAnalyzerInterface
{
    public function analyze(IncomingEmail $email): array;
}
```

Current implementation:

```php
FakeAIEmailAnalyzer
```

The fake implementation returns deterministic sample data.

A real implementation can later call:

* OpenAI API
* Anthropic Claude API
* Google Gemini API

without changing application architecture.

---

# Human Approval Flow

```text
Incoming Email
        ↓
AI Evaluation
        ↓
Task Draft Created
        ↓
Human Review
        ↓
Approve / Reject / Override
```

Human review is mandatory before a task can be considered final.

---

# Failure Handling

The system handles several failure scenarios.

## Duplicate Email

Emails are hashed using sender, subject, and body.

Duplicate submissions return:

```json
{
    "message": "Duplicate email detected"
}
```

---

## AI Failure

If AI processing fails:

* Evaluation record is stored
* Error message is persisted
* Email remains traceable

---

## Missing Information

AI may return:

```json
[
    "Missing browser version",
    "Missing reproduction steps"
]
```

to indicate incomplete client information.

---

## Approved Twice

Drafts can only be finalized once.

Attempting to approve, reject, or override an already finalized draft results in a validation error.

---

## Override Without Reason

Overrides require a reason to ensure auditability.

---

## Vague Email

Low-confidence AI results can flag:

* unclear requirements
* missing context
* insufficient detail

for human review.

---

# Running The Project

Install dependencies:

```bash
composer install
```

Configure environment:

```bash
cp .env.example .env
php artisan key:generate
```

Run migrations:

```bash
php artisan migrate
```

Start application:

```bash
php artisan serve
```

---

# Testing

Run all tests:

```bash
php artisan test
```

Run specific test:

```bash
php artisan test --filter=IncomingEmailApiTest
```

---

# Trade-offs and Simplifications

To keep the exercise focused:

* Authentication was omitted.
* Background queues were omitted.
* Real AI providers were mocked.
* Task creation after approval was not implemented.
* Simple hash-based duplicate detection was used.

These choices reduce complexity while preserving the core architecture.

---

# Future Improvements

Potential production enhancements:

* Real AI provider integration
* Async queue processing
* Authentication and authorization
* Project matching using client metadata
* Operator dashboard UI
* Webhooks for email ingestion
* Retry mechanisms
* Rate limiting
* Monitoring and observability
* Multi-tenant support
* Event sourcing and richer audit trails

---

# Conclusion

This implementation demonstrates a maintainable Laravel architecture that separates HTTP concerns, business logic, AI integration, and approval workflows.

The AI layer is replaceable, all generated drafts require human review, and the system maintains auditability through evaluation and approval records.
