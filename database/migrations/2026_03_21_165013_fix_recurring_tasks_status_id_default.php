<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class FixRecurringTasksStatusIdDefault extends Migration
{
    public function up()
    {
        Schema::table('recurring_tasks', function (Blueprint $table) {
            // Set status_id menjadi nullable atau default value
            if (Schema::hasColumn('recurring_tasks', 'status_id')) {
                $table->integer('status_id')->nullable()->default(null)->change();
            }
        });
    }

    public function down()
    {
        Schema::table('recurring_tasks', function (Blueprint $table) {
            if (Schema::hasColumn('recurring_tasks', 'status_id')) {
                $table->integer('status_id')->nullable(false)->default(1)->change();
            }
        });
    }
}