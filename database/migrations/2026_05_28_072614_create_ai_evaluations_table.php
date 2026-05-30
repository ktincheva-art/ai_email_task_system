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
        Schema::create('ai_evaluations', function (Blueprint $table) {
            $table->id(); 
            $table->foreignId('incoming_email_id') ->constrained(); 
            $table->string('provider'); 
            $table->longText('prompt'); 
            $table->longText('response') ->nullable(); 
            $table->boolean('success') ->default(false); 
            $table->text('error') ->nullable(); 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ai_evaluations');
    }
};
