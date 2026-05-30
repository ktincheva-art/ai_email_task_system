<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('task_drafts', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('incoming_email_id') ->constrained(); 
            $table->enum('type', [ 'bug', 'feature', 'question', 'support', 'unknown' ]); 
            $table->string('title'); $table->text('summary'); 
            $table->enum('priority', [ 'low', 'medium', 'high', 'critical' ]); 
            $table->string('suggested_project') ->nullable(); 
            $table->string('suggested_team') ->nullable(); 
            $table->decimal('confidence', 4, 2); 
            $table->json('missing_information') ->nullable(); 
            $table->text('suggested_next_action') ->nullable(); 
            $table->enum('status', [ 'pending', 'approved', 'rejected', 'overridden' ])->default('pending'); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('task_drafts');
    }
};
