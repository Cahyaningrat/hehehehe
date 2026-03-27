<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropStatusIdFromRecurringTasks extends Migration
{
    public function up()
    {
        Schema::table('recurring_tasks', function (Blueprint $table) {
            // Hapus foreign key dulu
            $table->dropForeign(['status_id']);
            
            // Hapus kolom
            $table->dropColumn('status_id');
        });
    }

    public function down()
    {
        Schema::table('recurring_tasks', function (Blueprint $table) {
            $table->foreignId('status_id')
                ->nullable()
                ->constrained('task_statuses')
                ->nullOnDelete();
        });
    }
}