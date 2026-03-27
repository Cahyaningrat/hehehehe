<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUserCapacitiesTable extends Migration
{
    public function up()
    {
        Schema::create('user_capacities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('workspace_id')->constrained()->cascadeOnDelete();
            $table->date('date');
            
            // Capacity settings
            $table->integer('daily_capacity_hours')->default(8);
            $table->integer('allocated_hours')->default(0);
            $table->integer('available_hours')->virtualAs('daily_capacity_hours - allocated_hours');
            
            // Focus areas
            $table->json('focus_tags')->nullable(); // tags user wants to focus on
            $table->json('blocked_slots')->nullable(); // time slots when user is unavailable
            
            // Performance metrics
            $table->integer('completed_tasks')->default(0);
            $table->decimal('focus_score', 5, 2)->default(0); // how focused user is
            
            $table->timestamps();
            
            $table->unique(['user_id', 'workspace_id', 'date']);
            $table->index(['user_id', 'date']);
            $table->index(['workspace_id', 'date']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_capacities');
    }
}