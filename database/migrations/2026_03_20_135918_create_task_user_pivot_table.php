<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Check if table exists
        if (Schema::hasTable('task_user')) {
            // Add missing columns if they don't exist
            Schema::table('task_user', function (Blueprint $table) {
                if (!Schema::hasColumn('task_user', 'assigned_at')) {
                    $table->timestamp('assigned_at')->nullable()->after('user_id');
                }
                
                if (!Schema::hasColumn('task_user', 'role')) {
                    $table->string('role')->nullable()->after('assigned_at');
                }
                
                if (!Schema::hasColumn('task_user', 'order')) {
                    $table->integer('order')->default(0)->after('role');
                }
                
                if (!Schema::hasColumn('task_user', 'status')) {
                    $table->string('status')->default('active')->after('order');
                }
            });
            
            // Update existing records
            DB::table('task_user')
                ->whereNull('assigned_at')
                ->update(['assigned_at' => DB::raw('created_at')]);
                
            DB::table('task_user')
                ->whereNull('status')
                ->update(['status' => 'active']);
        } else {
            // Create new pivot table with complete structure
            Schema::create('task_user', function (Blueprint $table) {
                $table->id();
                $table->foreignId('task_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('role')->nullable();
                $table->timestamp('assigned_at')->nullable();
                $table->integer('order')->default(0);
                $table->string('status')->default('active');
                $table->timestamps();
                
                // Add indexes for better performance
                $table->unique(['task_id', 'user_id']);
                $table->index(['task_id', 'assigned_at']);
                $table->index(['user_id', 'status']);
                $table->index(['task_id', 'order']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // If we want to rollback, we'll just remove the added columns
        if (Schema::hasTable('task_user')) {
            Schema::table('task_user', function (Blueprint $table) {
                $columns = ['assigned_at', 'role', 'order', 'status'];
                foreach ($columns as $column) {
                    if (Schema::hasColumn('task_user', $column)) {
                        $table->dropColumn($column);
                    }
                }
            });
        }
    }
};