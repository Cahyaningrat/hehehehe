<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRolesTable extends Migration
{
    public function up()
    {
        Schema::create('roles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('workspace_id')->nullable()->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('description')->nullable();
            $table->boolean('is_system')->default(false);
            $table->json('permissions');
            $table->enum('scope', ['global', 'workspace'])->default('workspace');
            $table->integer('hierarchy_level')->default(0);
            $table->timestamps();
            
            $table->unique(['workspace_id', 'name']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('roles');
    }
}