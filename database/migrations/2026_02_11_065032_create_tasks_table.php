<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTasksTable extends Migration
{
    public function up()
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->string('task_number')->unique()->index();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->longText('content')->nullable();
            $table->foreignId('status_id')->constrained('task_statuses')->restrictOnDelete();
            $table->foreignId('priority_id')->nullable()->constrained('task_priorities')->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('tasks')->cascadeOnDelete();
            
            // Time tracking
            $table->integer('estimated_hours')->nullable();
            $table->integer('actual_hours')->default(0);
            $table->integer('story_points')->nullable();
            
            // Dates
            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('archived_at')->nullable();
            
            // Progress
            $table->integer('progress')->default(0); 
            $table->enum('progress_type', ['manual', 'subtask'])->default('manual');
            
            // Relations
            $table->foreignId('project_id')->nullable()->index(); 
            $table->foreignId('sprint_id')->nullable()->index(); 
            // Metadata
            $table->enum('task_type', ['task', 'bug', 'feature', 'improvement', 'king'])->default('task');
            $table->enum('privacy', ['public', 'private', 'team'])->default('public');
            $table->json('custom_fields')->nullable();
            $table->json('dependencies')->nullable(); 
            
            // Performance
            $table->decimal('score', 5, 2)->default(0)->index();
            $table->integer('order')->default(0);
            
            $table->timestamps();
            $table->softDeletes();
            
            $table->index(['workspace_id', 'status_id']);
            $table->index(['workspace_id', 'priority_id']);
            $table->index(['workspace_id', 'due_date']);
            $table->index(['workspace_id', 'score']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('tasks');
    }
}