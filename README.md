# Website Portofolio (PPW Lanjut)

Aplikasi web portofolio pribadi berbasis **Laravel 12**. Pengunjung dapat melihat
daftar project, mencari dan memfilter, membuka detail project beserta galerinya,
serta mengirim pesan lewat form kontak. Admin mengelola semua data lewat panel `/post`.

- Nama: Devina Aulia
- NIM: 25/565484/SV/26956
- Mata kuliah: Praktikum Pemrograman Web Lanjut (SVPL214305)

## Domain dan Field Khusus

Domain aplikasi ini adalah **portofolio project**. Di panduan UAS disebut "item",
di aplikasi ini bernama **Project** (tabel `projects`).

Field khusus domain (hanya ada di domain portofolio):

| Field | Fungsi |
| ----- | ------ |
| `project_date` | Tanggal project dikerjakan | 
| `project_url` | Link demo project | 
| `repository_url` | Link repository project |

## Fitur

**Pengunjung**
- Beranda, halaman Experience, Education, dan Contact
- Daftar project dengan pagination (9 per halaman)
- Search judul dan deskripsi, filter kategori, filter teknologi, dan sorting.
  Semua parameter tetap ada di URL saat pindah halaman (`withQueryString()`)
- Detail project dengan galeri gambar
- Form kontak dengan validasi, rate limit, dan notifikasi lewat Job (queue)

**Admin** (`/post`, wajib login dan role admin)
- Dashboard: total project, total kategori, total teknologi, project terbaru, pesan belum dibaca
- CRUD project: validasi upload thumbnail, penggantian thumbnail menghapus file lama,
  galeri multi gambar, soft delete (trash, restore, hapus permanen)
- Pengelolaan skill, pengelolaan nama kategori, dan pesan masuk

**Teknis**
- REST API dengan API Resource dan rate limit
- Cache untuk data halaman publik (dibuang saat data diubah)
- Queue memakai driver database
- Feature test (PHPUnit)
- Docker Compose (app, queue worker, database)

## Teknologi

Laravel 12, PHP 8.2+, MySQL/MariaDB, Blade, Tailwind CSS, Vite, Docker Compose.

## Instalasi (Lokal)

```bash
git clone <url-repository>
cd ppw2-portfolio
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Atur koneksi database di `.env` (`DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`,
`DB_PASSWORD`), lalu:

```bash
php artisan migrate:fresh --seed
php artisan storage:link
npm run build
php artisan serve
```

Di terminal lain, jalankan worker queue:

```bash
php artisan queue:work
```

Pastikan `QUEUE_CONNECTION=database` di `.env`.

## Akun Admin Contoh

Hanya dibuat di lingkungan lokal (`APP_ENV=local`):

| Email | Password |
| ----- | -------- |
| admin@example.com | password123 |

Di server (production) akun admin dibuat dari `ADMIN_NAME`, `ADMIN_EMAIL`, dan
`ADMIN_PASSWORD` di file `.env` server, lalu `php artisan db:seed --force`.

## Endpoint API

| Method | Endpoint | Keterangan |
| ------ | -------- | ---------- |
| GET | `/api/projects` | Daftar project (paginasi) |
| GET | `/api/projects/{slug}` | Detail satu project |
| GET | `/api/categories` | Daftar kategori beserta jumlah project |
| GET | `/api/tags` | Daftar teknologi (tag) beserta jumlah project |

Rate limit: API 60 request per menit per IP. Form kontak (`POST /contact`) 3 request
per menit per IP; request ke-4 mendapat HTTP 429.

## Menjalankan Test

```bash
php artisan test
```

## Catatan Deployment

Aplikasi di-deploy dengan **Docker Compose** ke server praktikum. Tiga service:

| Service | Peran |
| ------- | ----- |
| `app` | Apache + PHP + Laravel (document root `public/`) |
| `queue` | `php artisan queue:work`, memproses job kontak |
| `db` | MariaDB 11.4 (hanya diakses app dan queue) |

URL server: http://43.173.28.249:8018

Langkah singkat di server:

```bash
git clone -b perbaikan-deploy <url-repository> portfolio-565484
cd portfolio-565484
# buat file .env production (APP_ENV=production, APP_DEBUG=false, DB_HOST=db, dst.)
docker compose up -d --build
docker compose exec -u www-data app php artisan migrate --force
docker compose exec -u www-data app php artisan db:seed --force
docker compose exec -u www-data app php artisan optimize
```

Urutan `db:seed` sebelum `optimize` disengaja, karena seeder admin membaca
`ADMIN_EMAIL` dan `ADMIN_PASSWORD` dari `.env`.

Deploy ulang: `git pull`, `docker compose up -d --build`, `migrate --force`, `optimize`.

## ERD

```mermaid
erDiagram
    CATEGORIES ||--o{ PROJECTS : "mengelompokkan"
    PROJECTS ||--o{ PROJECT_IMAGES : "memiliki galeri"
    PROJECTS ||--o{ PROJECT_TECHNOLOGY : "memakai"
    TECHNOLOGIES ||--o{ PROJECT_TECHNOLOGY : "dipakai oleh"

    CATEGORIES {
        bigint id PK
        string name
        string slug UK
        text description
        timestamp created_at
        timestamp updated_at
    }

    PROJECTS {
        bigint id PK
        bigint category_id FK
        string title
        string slug UK
        string short_description
        mediumText description
        string thumbnail
        enum status
        date project_date
        boolean is_featured
        string project_url
        string repository_url
        timestamp deleted_at
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_IMAGES {
        bigint id PK
        bigint project_id FK
        string image
        string caption
        int sort_order
        timestamp created_at
        timestamp updated_at
    }

    TECHNOLOGIES {
        bigint id PK
        string name
        string slug UK
        timestamp created_at
        timestamp updated_at
    }

    PROJECT_TECHNOLOGY {
        bigint id PK
        bigint project_id FK
        bigint technology_id FK
        timestamp created_at
        timestamp updated_at
    }

    USERS {
        bigint id PK
        string name
        string email UK
        string password
        string role
        string profile_photo
    }

    CONTACTS {
        bigint id PK
        string name
        string email
        string subject
        text message
        boolean is_read
        timestamp created_at
        timestamp updated_at
    }

    SKILLS {
        bigint id PK
        string name
        string category
        timestamp created_at
        timestamp updated_at
    }
```

Tabel `PROJECT_TECHNOLOGY` adalah tabel pivot relasi banyak-ke-banyak antara project dan
teknologi (pasangan `project_id` dan `technology_id` bersifat unik).
Tabel `USERS`, `CONTACTS`, dan `SKILLS` berdiri sendiri (tidak punya foreign key).
Tabel bawaan framework (`jobs`, `failed_jobs`, `cache`, `sessions`) tidak digambar.

## Video UAS

- Video demo dan bedah kode: https://drive.google.com/drive/folders/18g89oLDA3pfUa10WH0xB5uI23c3YAz6b
