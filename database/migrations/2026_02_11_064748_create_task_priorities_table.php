<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTaskPrioritiesTable extends Migration
{
    public function up()
    {
        Schema::create('task_priorities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('color')->default('#6B7280');
            $table->string('icon')->nullable();
            $table->integer('level')->default(0); // 0-100, higher = more priority
            $table->integer('order')->default(0);
            $table->boolean('is_default')->default(false);
            $table->timestamps();
            
            $table->unique(['workspace_id', 'name']);
            $table->index(['workspace_id', 'level']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('task_priorities');
    }
}