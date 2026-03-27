<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskStatusesTable extends Migration
{
    public function up()
    {
        Schema::create('task_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('color')->default('#6B7280');
            $table->string('icon')->nullable();
            $table->integer('order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->boolean('is_completed')->default(false);
            $table->enum('type', ['todo', 'in_progress', 'review', 'completed', 'debugging'])->default('todo');
            $table->json('rules')->nullable(); // automation rules
            $table->timestamps();
            
            $table->unique(['workspace_id', 'name']);
            $table->index(['workspace_id', 'order']);
        });
        
    }

    public function down()
    {
        Schema::dropIfExists('task_statuses');
    }
}