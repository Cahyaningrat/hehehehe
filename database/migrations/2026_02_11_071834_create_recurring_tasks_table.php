<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRecurringTasksTable extends Migration
{
    public function up()
    {
        Schema::create('recurring_tasks', function (Blueprint $table) {
            $table->id();

            // Relation
            $table->foreignId('workspace_id')
                  ->constrained()
                  ->cascadeOnDelete();

            $table->foreignId('created_by')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->foreignId('status_id')
                  ->constrained('task_statuses')
                  ->restrictOnDelete();

            $table->foreignId('priority_id')
                  ->nullable()
                  ->constrained('task_priorities')
                  ->nullOnDelete();

            // Basic Info
            $table->string('title');
            $table->text('description')->nullable();

            $table->enum('recurrence_type', [
                'daily',
                'weekly',
                'monthly',
                'yearly',
                'custom'
            ])->default('weekly');

            $table->json('recurrence_rule'); // cron-like or custom rule
            $table->date('start_date');
            $table->date('end_date')->nullable();
            $table->integer('occurrences')->nullable();

            $table->json('task_template'); // template for generated task
            $table->integer('estimated_hours')->nullable();

            $table->json('assignees')->nullable(); 
            $table->boolean('auto_assign')->default(true);

            $table->boolean('is_active')->default(true);
            $table->timestamp('last_generated_at')->nullable();
            $table->timestamp('next_occurrence')->nullable(); // ← FIXED
            $table->integer('generated_count')->default(0);

            $table->timestamps();
            $table->softDeletes();

            $table->index(['workspace_id', 'is_active']);
            $table->index(['created_by', 'next_occurrence']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('recurring_tasks');
    }
}
