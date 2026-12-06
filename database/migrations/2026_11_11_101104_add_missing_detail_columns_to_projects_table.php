<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {

            // Migrasi ini hanya menambah kolom yang belum ada, supaya aman
            // dijalankan setelah migrasi detail sebelumnya (tidak error duplikat).
            if (! Schema::hasColumn('projects', 'short_description')) {
                $table->string('short_description')->nullable();
            }

            if (! Schema::hasColumn('projects', 'project_date')) {
                $table->date('project_date')->nullable();
            }

            if (! Schema::hasColumn('projects', 'is_featured')) {
                $table->boolean('is_featured')->default(false);
            }

            if (! Schema::hasColumn('projects', 'project_url')) {
                $table->string('project_url')->nullable();
            }

            if (! Schema::hasColumn('projects', 'repository_url')) {
                $table->string('repository_url')->nullable();
            }

        });
    }

    public function down(): void
    {
        // Kolom-kolom ini dimiliki migrasi add_detail_columns (dijalankan lebih dulu),
        // jadi rollback-nya cukup dilakukan di sana. Tidak ada yang dihapus di sini.

    }
};