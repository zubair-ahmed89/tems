<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
             $table->engine = 'InnoDB';
            $table->id();

            $table->string('ticket_no')->unique();

            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            $table->foreignId('exchange_id')->constrained()->onDelete('cascade');

            $table->string('issue_type');

            $table->text('description');

            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');

            $table->enum('status', [
                'pending',
                'assigned',
                'in_progress',
                'resolved',
                'closed'
            ])->default('pending');

            $table->foreignId('assigned_to')
                  ->nullable()
                  ->constrained('users')
                  ->onDelete('set null');

            $table->timestamp('resolved_at')->nullable();

            $table->text('remarks')->nullable();

            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('complaints');
    }

    
};
