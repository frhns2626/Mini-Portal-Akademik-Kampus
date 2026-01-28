# Mini Portal Akademik


## 📋 Requirements

- PHP >= 8.1
- Composer
- MySQL atau database lain yang didukung Laravel
- XAMPP/WAMPP atau web server lain

## 🛠️ Installation

### 1. Clone Repository

```bash
git clone <repository-url>
cd Mini-portal-akademik
```

### 2. Install Dependencies

```bash
composer install
npm install
```

### 3. Setup Environment

Copy file `.env.example` menjadi `.env`:

```bash
copy .env.example .env
```

Edit file `.env` dan sesuaikan konfigurasi database:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=portal_akademik
DB_USERNAME=root
DB_PASSWORD=
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Create Database

Buat database baru di MySQL dengan nama `portal_akademik` (atau sesuai dengan `DB_DATABASE` di `.env`).

Jika menggunakan XAMPP/WAMPP:
1. Buka http://localhost/phpmyadmin
2. Klik "New" untuk membuat database baru
3. Beri nama `portal_akademik`
4. Klik "Create"

### 6. Run Migration & Seeder

Jalankan migration dan seeder untuk membuat tabel dan mengisi data dummy:

```bash
php artisan migrate:fresh --seed
```

Perintah ini akan:
- Membuat tabel `courses` dengan kolom UUID, course_code, name, sks, lecturer, description, category
- Mengisi tabel dengan 16 data mata kuliah dummy

### 7. Run Development Server

Buka dua terminal dan jalankan perintah berikut:

**Terminal 1 (Laravel Server):**
```bash
php artisan serve
```

**Terminal 2 (Vite Server):**
```bash
npm run dev
```

Aplikasi akan berjalan di: **http://localhost:8000**


## 🎯 Usage

### Mengakses Halaman Mata Kuliah

Buka browser dan akses:
```
http://localhost:8000/courses
```

### Fitur Pencarian

1. Ketik nama mata kuliah, kode mata kuliah, atau nama dosen di search bar
2. Hasil akan muncul secara otomatis tanpa perlu menekan tombol
3. Untuk kembali ke tampilan semua mata kuliah, hapus teks di search bar

### API Endpoint

**Search Courses**
```
GET /api/courses/search?query={search_term}
```

Response:
```json
{
  "success": true,
  "data": [
    {
      "id": "uuid",
      "course_code": "CS101",
      "name": "Pemrograman Dasar",
      "sks": 3,
      "lecturer": "Dr. Ahmad Santoso",
      "description": "Mata kuliah ini membahas...",
      "category": "Wajib",
      "created_at": "...",
      "updated_at": "..."
    }
  ],
  "count": 1
}
```

## 📁 Project Structure

```
Mini-portal-akademik/
├── app/
│   ├── Http/
│   │   └── Controllers/
│   │       ├── CourseController.php          # Controller untuk SSR
│   │       └── Api/
│   │           └── ApiCourseController.php   # API Controller (JSON)
│   └── Models/
│       └── Course.php                         # Model Course
├── database/
│   ├── migrations/
│   │   └── 2024_01_28_000001_create_courses_table.php
│   └── seeders/
│       ├── CourseSeeder.php
│       ├── DatabaseSeeder.php
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php                  # Layout utama
│       ├── courses/
│       │   └── index.blade.php                # Halaman daftar mata kuliah
│       └── vendor/
│           └── pagination/
│               └── tailwind.blade.php          # Custom pagination
├── routes/
│   ├── web.php                                # Web routes
│   └── api.php                                # API routes
└── package.json                               # npm configuration
```

## 🎨 Tech Stack

- **Backend**: Laravel 11
- **Frontend**: Blade Templates, Tailwind CSS
- **Tools**: Vite, NPM
- **JavaScript**: Vanilla JS (Fetch API)
- **Database**: MySQL



