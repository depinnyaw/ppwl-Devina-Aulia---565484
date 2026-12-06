<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Project;
use App\Models\Technology;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $categories = collect(['Web', 'Mobile', 'Desain', 'Data'])->map(
            fn ($name) => Category::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'description' => "Project kategori {$name}"]
            )
        );

        $technologies = collect(['Laravel', 'PHP', 'MySQL', 'Tailwind CSS', 'Kotlin', 'Figma', 'Docker'])->map(
            fn ($name) => Technology::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name]
            )
        );

        // Salin gambar contoh ke storage publik
        $thumbnails = [];
        $folder = database_path('seeders/images');

        if (File::isDirectory($folder)) {
            foreach (File::files($folder) as $file) {
                $path = 'projects/thumbnails/seed-' . $file->getFilename();
                Storage::disk('public')->put($path, File::get($file->getPathname()));
                $thumbnails[] = $path;
            }
        }

        $titles = [
            'Website Portofolio Pribadi', 'Aplikasi Katalog UMKM', 'Sistem Informasi Perpustakaan',
            'Aplikasi Kasir Sederhana', 'Landing Page Event Kampus', 'Dashboard Statistik Penjualan',
            'Aplikasi Catatan Harian', 'Website Toko Merchandise', 'Aplikasi Jadwal Kuliah',
            'Sistem Absensi Praktikum', 'Redesain Aplikasi Olahraga', 'Poster Digital Kegiatan UKM',
            'Aplikasi Pemesanan Makanan', 'Website Profil Organisasi', 'Sistem Peminjaman Alat Lab',
            'Aplikasi Pengingat Tugas', 'Website Edukasi Lingkungan', 'Dashboard Data Kependudukan',
            'Aplikasi Kuis Interaktif', 'Katalog Buku Online', 'Website Pendaftaran Lomba',
            'Aplikasi Pelacak Pengeluaran',
        ];

        foreach ($titles as $i => $title) {
            $project = Project::updateOrCreate(
                ['slug' => Str::slug($title)],
                [
                    'title' => $title,
                    'category_id' => $categories[$i % $categories->count()]->id,
                    'short_description' => "Ringkasan singkat untuk {$title}.",
                    'description' => "{$title} adalah project yang dikerjakan selama perkuliahan. "
                        . 'Project ini dibuat untuk melatih perancangan, implementasi, dan pengujian aplikasi.',
                    'status' => 'published',
                    'project_date' => now()->subDays(($i + 1) * 12)->toDateString(),
                    'is_featured' => $i < 4,
                    'thumbnail' => $thumbnails ? $thumbnails[$i % count($thumbnails)] : null,
                ]
            );

            $project->technologies()->sync(
                $technologies->random(3)->pluck('id')->all()
            );
        }
    }
}