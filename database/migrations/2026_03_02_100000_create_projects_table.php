<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── projects ─────────────────────────────────────────────────────
        // Tidak membuat tabel tasks karena sudah ada di migration sebelumnya.
        // Project di sini adalah "container" untuk tasks (via project_id di tasks table).
        Schema::create('projects', function (Blueprint $table) {
            $table->id();

            // Relasi ke workspace yang sudah ada
            $table->foreignId('workspace_id')
                  ->constrained('workspaces')
                  ->cascadeOnDelete();

            // Pemilik project (relasi ke users yang sudah ada)
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->string('name');
            $table->text('description')->nullable();

            // Warna untuk card UI: blue | teal | yellow | purple | pink
            $table->string('color', 20)->default('blue');

            // Tipe: personal (hanya owner) atau team (bisa punya members)
            $table->enum('type', ['personal', 'team'])->default('personal');

            // Status project
            $table->enum('status', ['active', 'on_hold', 'completed', 'archived'])
                  ->default('active');

            $table->date('start_date')->nullable();
            $table->date('due_date')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamp('archived_at')->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Indexes
            $table->index(['workspace_id', 'user_id']);
            $table->index(['workspace_id', 'status']);
        });

        // ── project_members (pivot: project ↔ users) ──────────────────
        Schema::create('project_members', function (Blueprint $table) {
            $table->id();

            $table->foreignId('project_id')
                  ->constrained('projects')
                  ->cascadeOnDelete();

            $table->foreignId('user_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            // Role dalam project: owner | manager | member | viewer
            $table->string('role', 20)->default('member');

            $table->timestamps();

            $table->unique(['project_id', 'user_id']);
        });

        // ── Tambah foreign key project_id ke tasks (jika belum ada constraint) ──
        // tasks.project_id sudah ada sebagai column di migration tasks,
        // tapi belum ada foreign key constraint (nullable()->index() saja).
        // Kita tambahkan constraint-nya sekarang.
        Schema::table('tasks', function (Blueprint $table) {
            // Cek dulu agar tidak error jika constraint sudah ada
            $table->foreign('project_id')
                  ->references('id')
                  ->on('projects')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        // Hapus foreign key dari tasks dulu sebelum drop projects
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropForeign(['project_id']);
        });

        Schema::dropIfExists('project_members');
        Schema::dropIfExists('projects');
    }
};