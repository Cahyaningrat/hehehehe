<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskAssignmentsTable extends Migration
{
    public function up()
    {
        Schema::create('task_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('role', ['assignee', 'reviewer', 'watcher', 'follower'])->default('assignee');
            $table->boolean('is_primary')->default(false);
            $table->timestamp('assigned_at')->useCurrent();
            $table->timestamp('unassigned_at')->nullable();
            $table->timestamps();
            
            $table->unique(['task_id', 'user_id', 'role']);
            $table->index(['user_id', 'task_id']);
            $table->index(['task_id', 'is_primary']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('task_assignments');
    }
}