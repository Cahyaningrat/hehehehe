<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Pastikan data valid JSON sebelum diubah tipe kolom
        DB::table('recurring_tasks')->get()->each(function ($task) {

            foreach (['assignees', 'recurrence_rule', 'task_template'] as $column) {
                $value = $task->$column;

                if (is_string($value)) {
                    $decoded = json_decode($value, true);

                    if (json_last_error() === JSON_ERROR_NONE) {
                        DB::table('recurring_tasks')
                            ->where('id', $task->id)
                            ->update([$column => json_encode($decoded)]);
                    } else {
                        DB::table('recurring_tasks')
                            ->where('id', $task->id)
                            ->update([$column => json_encode([])]);
                    }
                }
            }
        });

        // Ubah tipe kolom jadi JSON
        DB::statement('ALTER TABLE recurring_tasks MODIFY assignees JSON');
        DB::statement('ALTER TABLE recurring_tasks MODIFY recurrence_rule JSON');
        DB::statement('ALTER TABLE recurring_tasks MODIFY task_template JSON');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE recurring_tasks MODIFY assignees TEXT');
        DB::statement('ALTER TABLE recurring_tasks MODIFY recurrence_rule TEXT');
        DB::statement('ALTER TABLE recurring_tasks MODIFY task_template TEXT');
    }
};