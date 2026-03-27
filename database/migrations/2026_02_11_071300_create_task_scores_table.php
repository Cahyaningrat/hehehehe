<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskScoresTable extends Migration
{
    public function up()
    {
        Schema::create('task_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->decimal('urgency_score', 5, 2)->default(0); // based on due date
            $table->decimal('importance_score', 5, 2)->default(0); // based on business value
            $table->decimal('complexity_score', 5, 2)->default(0); // based on estimated hours
            $table->decimal('dependency_score', 5, 2)->default(0); // based on blocked tasks
            $table->decimal('freshness_score', 5, 2)->default(0); // based on creation date
            $table->decimal('final_score', 5, 2)->default(0);
            $table->json('score_components')->nullable(); // breakdown of scoring
            $table->date('calculated_at');
            $table->timestamps();
            
            $table->unique(['task_id', 'calculated_at']);
            $table->index(['task_id', 'final_score']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('task_scores');
    }
}