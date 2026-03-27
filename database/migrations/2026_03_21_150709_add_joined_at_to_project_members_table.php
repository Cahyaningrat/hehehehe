<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddJoinedAtToProjectMembersTable extends Migration
{
    public function up()
    {
        Schema::table('project_members', function (Blueprint $table) {
            if (!Schema::hasColumn('project_members', 'joined_at')) {
                $table->timestamp('joined_at')->nullable()->after('role');
            }
        });
    }

    public function down()
    {
        Schema::table('project_members', function (Blueprint $table) {
            $table->dropColumn('joined_at');
        });
    }
}