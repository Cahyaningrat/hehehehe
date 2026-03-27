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
        Schema::table('workspaces', function (Blueprint $table) {
            if (!Schema::hasColumn('workspaces', 'timezone')) {
                $table->string('timezone')->default('Asia/Jakarta')->after('owner_id');
            }
            
            if (!Schema::hasColumn('workspaces', 'work_start')) {
                $table->string('work_start')->default('09:00')->after('timezone');
            }
            
            if (!Schema::hasColumn('workspaces', 'work_end')) {
                $table->string('work_end')->default('17:00')->after('work_start');
            }
            
            if (!Schema::hasColumn('workspaces', 'work_days')) {
                $table->json('work_days')->nullable()->after('work_end');
            }
            
            // if (!Schema::hasColumn('workspaces', 'logo')) {
            //     $table->string('logo')->nullable()->after('work_days');
            // }
            
            if (!Schema::hasColumn('workspaces', 'settings')) {
                $table->json('settings')->nullable()->after('logo');
            }
        });
        
        // Jika perlu, update default values untuk kolom yang sudah ada tapi kosong
        DB::table('workspaces')
            ->whereNull('timezone')
            ->update(['timezone' => 'Asia/Jakarta']);
            
        DB::table('workspaces')
            ->whereNull('work_start')
            ->update(['work_start' => '09:00']);
            
        DB::table('workspaces')
            ->whereNull('work_end')
            ->update(['work_end' => '17:00']);
            
        DB::table('workspaces')
            ->whereNull('work_days')
            ->update(['work_days' => json_encode(['Mon', 'Tue', 'Wed', 'Thu', 'Fri'])]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('workspaces', function (Blueprint $table) {
            $columns = [];
            
            if (Schema::hasColumn('workspaces', 'timezone')) {
                $columns[] = 'timezone';
            }
            
            if (Schema::hasColumn('workspaces', 'work_start')) {
                $columns[] = 'work_start';
            }
            
            if (Schema::hasColumn('workspaces', 'work_end')) {
                $columns[] = 'work_end';
            }
            
            if (Schema::hasColumn('workspaces', 'work_days')) {
                $columns[] = 'work_days';
            }
            
            if (Schema::hasColumn('workspaces', 'settings')) {
                $columns[] = 'settings';
            }
            
            if (!empty($columns)) {
                $table->dropColumn($columns);
            }
        });
    }
};