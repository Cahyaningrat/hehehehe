<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRemindersTable extends Migration
{
    public function up()
    {
        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('task_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->timestamp('remind_at');
            $table->enum('reminder_type', ['before_due', 'absolute_time', 'recurring'])->default('absolute_time');
            $table->json('recurrence_rule')->nullable(); // for recurring reminders
            $table->boolean('is_sent')->default(false);
            $table->timestamp('sent_at')->nullable();
            $table->boolean('is_dismissed')->default(false);
            $table->timestamp('dismissed_at')->nullable();
            $table->timestamps();
            
            $table->index(['user_id', 'remind_at', 'is_sent']);
            $table->index(['task_id', 'remind_at']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('reminders');
    }
}