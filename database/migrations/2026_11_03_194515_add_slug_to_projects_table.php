<?php

use App\Models\Project;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Sebelumnya migrasi ini hanya membuat index unik tanpa membuat kolomnya,
        // sehingga gagal di database kosong. Sekarang kolom dibuat jika belum ada.
        if (! Schema::hasColumn('projects', 'slug')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->string('slug')->nullable()->after('title');
            });
        }

        // Isi slug untuk project lama yang belum punya (aman dijalankan berulang).
        Project::generateMissingSlugs();

        if (! Schema::hasIndex('projects', ['slug'], 'unique')) {
            Schema::table('projects', function (Blueprint $table) {
                $table->unique('slug');
            });
        }
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropColumn('slug');
        });
    }
};
