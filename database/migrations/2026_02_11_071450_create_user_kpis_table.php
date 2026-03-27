<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserKpisTable extends Migration
{
    public function up()
    {
        Schema::create('user_kpis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->date('period'); // weekly, monthly, quarterly
            
            // Completion metrics
            $table->integer('tasks_assigned')->default(0);
            $table->integer('tasks_completed')->default(0);
            $table->integer('tasks_overdue')->default(0);
            $table->decimal('completion_rate', 5, 2)->default(0);
            
            // Time metrics
            $table->integer('estimated_hours')->default(0);
            $table->integer('actual_hours')->default(0);
            $table->decimal('accuracy_rate', 5, 2)->default(0); // estimated vs actual
            
            // Quality metrics
            $table->integer('reopened_tasks')->default(0);
            $table->decimal('quality_score', 5, 2)->default(0);
            
            // Focus metrics
            $table->integer('context_switches')->default(0);
            $table->decimal('focus_score', 5, 2)->default(0);
            
            // Collaboration metrics
            $table->integer('comments_made')->default(0);
            $table->integer('tasks_reviewed')->default(0);
            $table->decimal('collaboration_score', 5, 2)->default(0);
            
            // Overall score
            $table->decimal('overall_score', 5, 2)->default(0);
            
            $table->json('detailed_metrics')->nullable();
            $table->timestamps();
            
            $table->unique(['user_id', 'workspace_id', 'period']);
            $table->index(['user_id', 'period']);
            $table->index(['workspace_id', 'period']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_kpis');
    }
}