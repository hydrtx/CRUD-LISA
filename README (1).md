# SIM Database Karyawan – PT Galangan Kapal (Laravel + MySQL)

Panduan langkah demi langkah mengerjakan Tugas Besar **Sistem Informasi Bisnis dan Visualisasi Data** dengan tema **Manajemen SDM – Database Karyawan (CRUD)**, dijalankan di **localhost (Laragon)** memakai **Laravel**.

Supaya sesuai arahan dosen (diharapkan bidang maritim) dan tidak sama dengan kelompok lain, konsepnya dibuat spesifik: **database karyawan galangan kapal**, lengkap dengan pencatatan **sertifikasi kompetensi** (juru las, K3, BST, rigger) dan peringatan sertifikat yang akan kedaluwarsa.

---Markdown Preview Mermaid Support

## Daftar Isi
1. [Deskripsi tema & urgensi](#1-deskripsi-tema--urgensi)
2. [Perancangan: ERD & relational table](#2-perancangan-erd--relational-table)
3. [Persiapan tools](#3-persiapan-tools)
4. [Membuat project Laravel](#4-membuat-project-laravel)
5. [Koneksi database (.env)](#5-koneksi-database-env)
6. [Migration (membuat tabel, PK, FK)](#6-migration-membuat-tabel-pk-fk)
7. [Model & relasi Eloquent](#7-model--relasi-eloquent)
8. [Seeder (dummy data)](#8-seeder-dummy-data)
9. [Middleware role admin](#9-middleware-role-admin)
10. [Controller](#10-controller)
11. [Routes](#11-routes)
12. [Views (Blade + Bootstrap)](#12-views-blade--bootstrap)
13. [Menjalankan aplikasi](#13-menjalankan-aplikasi)
14. [Dokumentasi query SQL (untuk laporan)](#14-dokumentasi-query-sql-untuk-laporan)
15. [Export file .sql](#15-export-file-sql)
16. [Prompt vibe coding dengan Claude (Tahap 1–3)](#16-prompt-vibe-coding-dengan-claude-tahap-13)
17. [Checklist pengumpulan](#17-checklist-pengumpulan)
18. [Troubleshooting](#18-troubleshooting)

---

## 1. Deskripsi tema & urgensi

**Latar belakang.** Galangan kapal mempekerjakan banyak tenaga kerja dengan status berbeda (tetap, kontrak, harian) yang tersebar di departemen produksi lambung (hull), outfitting, docking, QC, dll. Banyak pekerjaan (pengelasan, pekerjaan di ketinggian, ruang terbatas) hanya boleh dikerjakan oleh pekerja **bersertifikat**.

**Permasalahan bisnis.**
- Data karyawan tersebar di Excel/berkas fisik → sering duplikat dan tidak sinkron.
- HRD sulit mengetahui siapa yang sertifikatnya sudah/akan habis → risiko pelanggaran K3 dan temuan audit klasifikasi (BKI).
- Manajemen tidak punya gambaran cepat: jumlah karyawan per departemen, komposisi status kerja, total beban gaji.

**Mengapa butuh SIM.** Satu database terpusat dengan CRUD, relasi yang jelas, dan dashboard visual membuat data **akurat, real-time, dan mudah dicari**.

**Manfaat.**
| Aspek | Manfaat |
|---|---|
| Efektivitas | Penempatan pekerja sesuai sertifikasinya |
| Efisiensi | Input/cari/ubah data dalam hitungan detik, tanpa arsip kertas |
| Pengambilan keputusan | Dashboard jumlah karyawan, beban gaji, komposisi status |
| Pengendalian | Peringatan sertifikat kedaluwarsa ≤ 90 hari, hak akses berbasis role |

**Role pengguna.**
| Role | Hak akses |
|---|---|
| `admin` (HRD) | Lihat + tambah + ubah + hapus semua data |
| `manajer` | Hanya melihat dashboard & data (read-only) |

---

## 2. Perancangan: ERD & relational table

### 2.1 ERD (Mermaid)

Tempel kode ini di <https://mermaid.live> untuk mendapatkan gambar ERD (lalu screenshot untuk laporan). GitHub juga otomatis merender blok ini.

```mermaid
<iframe src="https://mermaid.live/embed?theme=default&look=classic&mode=light#pako:eNq1U02L2zAQ_StCpxayh7365hIvpGnDkk0pLQYziSbKWF9GlrstSf57cbbOOo7Mbg416OCZefPePGn2fOME8oSjnxJIDyb3uWWMsWn2mC5X2ddswQ6Huzu3Z_N0-SP9ni5YwnJu0EJjJbEP98niY8472Of0U7pK4xhBJawhDCHnmhZzOLBptkpnX4oBnSFN6kR3P4bt8RVP2XI1e5jN06dZ1wAlWPkK7Ve8hRb0Qv-Cjli072LttyZJNjAS7HHej_8Cv9mBZ8oJZN-iKQsGYnHtFNTUZY5Dt2-iH3II3JABzSSUVFROORXLhsaWYCXYKxHnO7hNBVXv9ABtY1iJlupCoQZD9kIfBGQBrJSgCw078tGerthVsQQaID0QEvB3YKDBQBhlMlA36kplHSA0rUxfQsQMgRX4gAZtQYI9zCMlpw2BQf74-uIuV-Ndjv-LK_B_4LlrPRnx3hUqjF5M9VyNgNZVWY_dZbEGq0ZwHhVasvJq0v4G_u_lqtCiX1MYfdnFzWqinkcKavSBttQu93VNz6dz3fiLDBczXKUVCNAN-BouxmwPn3DpSfAk-AYn3KA30P7yfc7DDg3mPMm5wC00OuR8knPtnDoFNxrqmjY5P_IJr8D-dM50fbxr5I4nW9A1Hv8CkS73OA" width="100%" height="480" style="border:0" loading="lazy" title="Mermaid diagram" sandbox="allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"></iframe><iframe src="https://mermaid.live/embed?theme=default&look=classic&mode=light#pako:eNq1U02L2zAQ_StCpxayh7365hIvpGnDkk0pLQYziSbKWF9GlrstSf57cbbOOo7Mbg416OCZefPePGn2fOME8oSjnxJIDyb3uWWMsWn2mC5X2ddswQ6Huzu3Z_N0-SP9ni5YwnJu0EJjJbEP98niY8472Of0U7pK4xhBJawhDCHnmhZzOLBptkpnX4oBnSFN6kR3P4bt8RVP2XI1e5jN06dZ1wAlWPkK7Ve8hRb0Qv-Cjli072LttyZJNjAS7HHej_8Cv9mBZ8oJZN-iKQsGYnHtFNTUZY5Dt2-iH3II3JABzSSUVFROORXLhsaWYCXYKxHnO7hNBVXv9ABtY1iJlupCoQZD9kIfBGQBrJSgCw078tGerthVsQQaID0QEvB3YKDBQBhlMlA36kplHSA0rUxfQsQMgRX4gAZtQYI9zCMlpw2BQf74-uIuV-Ndjv-LK_B_4LlrPRnx3hUqjF5M9VyNgNZVWY_dZbEGq0ZwHhVasvJq0v4G_u_lqtCiX1MYfdnFzWqinkcKavSBttQu93VNz6dz3fiLDBczXKUVCNAN-BouxmwPn3DpSfAk-AYn3KA30P7yfc7DDg3mPMm5wC00OuR8knPtnDoFNxrqmjY5P_IJr8D-dM50fbxr5I4nW9A1Hv8CkS73OA" width="100%" height="480" style="border:0" loading="lazy" title="Mermaid diagram" sandbox="allow-scripts allow-same-origin allow-popups allow-popups-to-escape-sandbox"></iframe>

### 2.2 Kardinalitas (syarat minimal 2 jenis — di sini ada 3)

| Relasi | Kardinalitas | Cara implementasi |
|---|---|---|
| Departemen → Karyawan | **One-to-Many** | FK `karyawan.departemen_id` |
| Jabatan → Karyawan | **One-to-Many** | FK `karyawan.jabatan_id` |
| Karyawan → Detail Karyawan | **One-to-One** | FK `detail_karyawan.karyawan_id` + `UNIQUE` |
| Karyawan ↔ Sertifikasi | **Many-to-Many** | Tabel pivot `karyawan_sertifikasi` |

### 2.3 Relational table

**departemen**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED AUTO_INCREMENT | **PK** |
| kode | VARCHAR(10) | UNIQUE, mis. `HUL` |
| nama | VARCHAR(100) | |
| lokasi | VARCHAR(100) NULL | mis. Workshop A |
| created_at, updated_at | TIMESTAMP NULL | |

**jabatan**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED | **PK** |
| nama | VARCHAR(100) | |
| gaji_pokok | DECIMAL(12,2) | |
| tunjangan | DECIMAL(12,2) | default 0 |

**karyawan**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED | **PK** |
| nip | VARCHAR(20) | UNIQUE |
| nama | VARCHAR(100) | |
| jenis_kelamin | ENUM('L','P') | |
| tanggal_lahir | DATE | |
| no_hp | VARCHAR(20) NULL | |
| email | VARCHAR(100) | UNIQUE |
| alamat | TEXT NULL | |
| tanggal_masuk | DATE | |
| status_kerja | ENUM('Tetap','Kontrak','Harian') | |
| departemen_id | BIGINT UNSIGNED | **FK** → departemen.id (RESTRICT) |
| jabatan_id | BIGINT UNSIGNED | **FK** → jabatan.id (RESTRICT) |

**detail_karyawan**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED | **PK** |
| karyawan_id | BIGINT UNSIGNED | **FK** → karyawan.id, UNIQUE (1:1), CASCADE |
| no_ktp | VARCHAR(16) | UNIQUE |
| npwp, no_bpjs | VARCHAR(20) NULL | |
| nama_bank | VARCHAR(50) NULL | |
| no_rekening | VARCHAR(30) NULL | |

**sertifikasi**
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED | **PK** |
| kode | VARCHAR(20) | UNIQUE |
| nama | VARCHAR(100) | |
| penerbit | VARCHAR(100) | mis. BNSP, Kemnaker, BKI |

**karyawan_sertifikasi** (pivot M:N)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | BIGINT UNSIGNED | **PK** |
| karyawan_id | BIGINT UNSIGNED | **FK** → karyawan.id, CASCADE |
| sertifikasi_id | BIGINT UNSIGNED | **FK** → sertifikasi.id, CASCADE |
| no_sertifikat | VARCHAR(50) | |
| tanggal_terbit | DATE | |
| tanggal_kadaluarsa | DATE NULL | |
| | | UNIQUE(karyawan_id, sertifikasi_id) |

Ditambah tabel bawaan Laravel `users` (login) dengan kolom tambahan `role`.

---

## 3. Persiapan tools

| Tool | Keterangan |
|---|---|
| **Laragon Full** | Sudah berisi Apache/Nginx, PHP 8.2+, MySQL, Composer |
| **phpMyAdmin** | Laragon: klik kanan tray → *Tools → Quick add → phpMyAdmin*, buka `http://localhost/phpmyadmin` (user `root`, password kosong) |
| **VS Code** | Editor |
| Browser | Chrome/Edge |

Cek di **Terminal Laragon** (tombol *Terminal*):
```bash
php -v        # minimal 8.2
composer -V
```
> Jika PHP < 8.2: klik kanan Laragon → *PHP → Version* → pilih versi 8.2/8.3 (unduh dari windows.php.net bila belum ada).

---

## 4. Membuat project Laravel

```bash
cd C:\laragon\www
composer create-project laravel/laravel sim-karyawan
cd sim-karyawan
```

Buat file-file yang dibutuhkan:
```bash
# Model (tanpa -m, migration dibuat manual agar nama tabel tidak dijamakkan)
php artisan make:model Departemen
php artisan make:model Jabatan
php artisan make:model Karyawan
php artisan make:model DetailKaryawan
php artisan make:model Sertifikasi

# Migration — JALANKAN BERURUTAN (urutan = urutan pembuatan tabel)
php artisan make:migration create_departemen_table
php artisan make:migration create_jabatan_table
php artisan make:migration create_karyawan_table
php artisan make:migration create_detail_karyawan_table
php artisan make:migration create_sertifikasi_table
php artisan make:migration create_karyawan_sertifikasi_table

# Controller
php artisan make:controller AuthController
php artisan make:controller DashboardController --invokable
php artisan make:controller KaryawanController
php artisan make:controller DepartemenController
php artisan make:controller JabatanController
php artisan make:controller SertifikasiController

# Middleware
php artisan make:middleware AdminOnly
```

Struktur akhir yang akan kita isi:
```
sim-karyawan/
├── app/Http/Controllers/  (Auth, Dashboard, Karyawan, Departemen, Jabatan, Sertifikasi)
├── app/Http/Middleware/AdminOnly.php
├── app/Models/            (User, Departemen, Jabatan, Karyawan, DetailKaryawan, Sertifikasi)
├── database/migrations/
├── database/seeders/DatabaseSeeder.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── auth/login.blade.php
│   ├── dashboard.blade.php
│   ├── karyawan/ (index, form, show)
│   ├── departemen/ (index, form)
│   ├── jabatan/ (index, form)
│   └── sertifikasi/ (index, form)
└── routes/web.php
```

---

## 5. Koneksi database (.env)

1. Buka phpMyAdmin → **New** → buat database `sim_karyawan` (collation `utf8mb4_unicode_ci`).
2. Edit file `.env` (Laravel 11+ default-nya SQLite, **wajib diganti**):

```env
APP_NAME="SIM Karyawan Galangan"
APP_URL=http://127.0.0.1:8000
APP_FAKER_LOCALE=id_ID

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sim_karyawan
DB_USERNAME=root
DB_PASSWORD=
```

> **Penjelasan untuk laporan (koneksi DB ke website):** Laravel membaca `.env` → `config/database.php` → membuat koneksi PDO ke MySQL. Setiap request, Controller memanggil Model (Eloquent) yang menerjemahkan perintah menjadi query SQL (`SELECT`, `INSERT`, `UPDATE`, `DELETE`) lalu hasilnya ditampilkan oleh View (Blade). Karena data dibaca langsung dari MySQL setiap kali halaman dibuka, informasi selalu **real-time**.

---

## 6. Migration (membuat tabel, PK, FK)

### 6.1 Tambah kolom `role` di tabel users
Buka `database/migrations/0001_01_01_000000_create_users_table.php`, di dalam `Schema::create('users', ...)` tambahkan setelah `password`:
```php
$table->string('role', 20)->default('manajer');
```

### 6.2 `..._create_departemen_table.php`
```php
public function up(): void
{
    Schema::create('departemen', function (Blueprint $table) {
        $table->id();
        $table->string('kode', 10)->unique();
        $table->string('nama', 100);
        $table->string('lokasi', 100)->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('departemen');
}
```

### 6.3 `..._create_jabatan_table.php`
```php
public function up(): void
{
    Schema::create('jabatan', function (Blueprint $table) {
        $table->id();
        $table->string('nama', 100);
        $table->decimal('gaji_pokok', 12, 2);
        $table->decimal('tunjangan', 12, 2)->default(0);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('jabatan');
}
```

### 6.4 `..._create_karyawan_table.php`
```php
public function up(): void
{
    Schema::create('karyawan', function (Blueprint $table) {
        $table->id();
        $table->string('nip', 20)->unique();
        $table->string('nama', 100);
        $table->enum('jenis_kelamin', ['L', 'P']);
        $table->date('tanggal_lahir');
        $table->string('no_hp', 20)->nullable();
        $table->string('email', 100)->unique();
        $table->text('alamat')->nullable();
        $table->date('tanggal_masuk');
        $table->enum('status_kerja', ['Tetap', 'Kontrak', 'Harian']);
        $table->foreignId('departemen_id')->constrained('departemen')
              ->cascadeOnUpdate()->restrictOnDelete();
        $table->foreignId('jabatan_id')->constrained('jabatan')
              ->cascadeOnUpdate()->restrictOnDelete();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('karyawan');
}
```

### 6.5 `..._create_detail_karyawan_table.php` (One-to-One)
```php
public function up(): void
{
    Schema::create('detail_karyawan', function (Blueprint $table) {
        $table->id();
        $table->foreignId('karyawan_id')->unique()   // UNIQUE = 1:1
              ->constrained('karyawan')->cascadeOnDelete();
        $table->string('no_ktp', 16)->unique();
        $table->string('npwp', 20)->nullable();
        $table->string('no_bpjs', 20)->nullable();
        $table->string('nama_bank', 50)->nullable();
        $table->string('no_rekening', 30)->nullable();
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('detail_karyawan');
}
```

### 6.6 `..._create_sertifikasi_table.php`
```php
public function up(): void
{
    Schema::create('sertifikasi', function (Blueprint $table) {
        $table->id();
        $table->string('kode', 20)->unique();
        $table->string('nama', 100);
        $table->string('penerbit', 100);
        $table->timestamps();
    });
}

public function down(): void
{
    Schema::dropIfExists('sertifikasi');
}
```

### 6.7 `..._create_karyawan_sertifikasi_table.php` (Many-to-Many)
```php
public function up(): void
{
    Schema::create('karyawan_sertifikasi', function (Blueprint $table) {
        $table->id();
        $table->foreignId('karyawan_id')->constrained('karyawan')->cascadeOnDelete();
        $table->foreignId('sertifikasi_id')->constrained('sertifikasi')->cascadeOnDelete();
        $table->string('no_sertifikat', 50);
        $table->date('tanggal_terbit');
        $table->date('tanggal_kadaluarsa')->nullable();
        $table->timestamps();
        $table->unique(['karyawan_id', 'sertifikasi_id']);
    });
}

public function down(): void
{
    Schema::dropIfExists('karyawan_sertifikasi');
}
```

---

## 7. Model & relasi Eloquent

> Penting: Laravel otomatis menjamakkan nama tabel dalam bahasa Inggris (`karyawans`), jadi setiap model diberi `$table` secara eksplisit.

**`app/Models/User.php`** — tambahkan `'role'` ke `$fillable`, lalu tambahkan method:
```php
public function isAdmin(): bool
{
    return $this->role === 'admin';
}
```

**`app/Models/Departemen.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Departemen extends Model
{
    protected $table = 'departemen';
    protected $fillable = ['kode', 'nama', 'lokasi'];

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class);          // 1:N
    }
}
```

**`app/Models/Jabatan.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jabatan extends Model
{
    protected $table = 'jabatan';
    protected $fillable = ['nama', 'gaji_pokok', 'tunjangan'];

    public function karyawan()
    {
        return $this->hasMany(Karyawan::class);          // 1:N
    }
}
```

**`app/Models/Karyawan.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Karyawan extends Model
{
    protected $table = 'karyawan';
    protected $fillable = [
        'nip', 'nama', 'jenis_kelamin', 'tanggal_lahir', 'no_hp', 'email',
        'alamat', 'tanggal_masuk', 'status_kerja', 'departemen_id', 'jabatan_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
        'tanggal_masuk' => 'date',
    ];

    public function departemen()
    {
        return $this->belongsTo(Departemen::class);       // N:1
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);          // N:1
    }

    public function detail()
    {
        return $this->hasOne(DetailKaryawan::class);      // 1:1
    }

    public function sertifikasi()
    {
        return $this->belongsToMany(Sertifikasi::class, 'karyawan_sertifikasi')   // M:N
            ->withPivot('no_sertifikat', 'tanggal_terbit', 'tanggal_kadaluarsa')
            ->withTimestamps();
    }
}
```

**`app/Models/DetailKaryawan.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailKaryawan extends Model
{
    protected $table = 'detail_karyawan';
    protected $fillable = ['karyawan_id', 'no_ktp', 'npwp', 'no_bpjs', 'nama_bank', 'no_rekening'];

    public function karyawan()
    {
        return $this->belongsTo(Karyawan::class);
    }
}
```

**`app/Models/Sertifikasi.php`**
```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sertifikasi extends Model
{
    protected $table = 'sertifikasi';
    protected $fillable = ['kode', 'nama', 'penerbit'];

    public function karyawan()
    {
        return $this->belongsToMany(Karyawan::class, 'karyawan_sertifikasi')
            ->withPivot('no_sertifikat', 'tanggal_terbit', 'tanggal_kadaluarsa')
            ->withTimestamps();
    }
}
```

---

## 8. Seeder (dummy data)

Ganti isi **`database/seeders/DatabaseSeeder.php`**:
```php
<?php

namespace Database\Seeders;

use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Sertifikasi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create(['name' => 'Admin HRD', 'email' => 'admin@galangan.test',
            'password' => Hash::make('password'), 'role' => 'admin']);
        User::create(['name' => 'Manajer Produksi', 'email' => 'manajer@galangan.test',
            'password' => Hash::make('password'), 'role' => 'manajer']);

        foreach ([
            ['HUL', 'Produksi Hull Construction', 'Workshop A'],
            ['OUT', 'Outfitting', 'Workshop B'],
            ['DOK', 'Docking & Repair', 'Graving Dock 1'],
            ['QC',  'Quality Control', 'Gedung QC'],
            ['HRD', 'Sumber Daya Manusia', 'Gedung Kantor'],
            ['KEU', 'Keuangan', 'Gedung Kantor'],
            ['RND', 'Riset & Desain', 'Gedung Engineering'], // sengaja tanpa karyawan (demo LEFT JOIN)
        ] as [$kode, $nama, $lokasi]) {
            Departemen::create(compact('kode', 'nama', 'lokasi'));
        }

        foreach ([
            ['Manajer', 15000000, 5000000],
            ['Supervisor', 9000000, 2500000],
            ['Welder', 6000000, 1500000],
            ['Fitter', 5500000, 1200000],
            ['Inspektor QC', 7000000, 1500000],
            ['Staf Administrasi', 5000000, 800000],
        ] as [$nama, $gaji, $tunj]) {
            Jabatan::create(['nama' => $nama, 'gaji_pokok' => $gaji, 'tunjangan' => $tunj]);
        }

        foreach ([
            ['WLD-3G', 'Juru Las SMAW 3G', 'BKI'],
            ['WLD-6G', 'Juru Las Pipa 6G', 'BKI'],
            ['K3-UMUM', 'Ahli K3 Umum', 'Kemnaker RI'],
            ['BST', 'Basic Safety Training', 'Kemenhub'],
            ['RIG', 'Rigger', 'Kemnaker RI'],
            ['NDT-UT', 'NDT Ultrasonic Level II', 'BNSP'], // sengaja belum dimiliki siapa pun
        ] as [$kode, $nama, $penerbit]) {
            Sertifikasi::create(compact('kode', 'nama', 'penerbit'));
        }

        $departemen  = Departemen::where('kode', '!=', 'RND')->get();
        $jabatan     = Jabatan::all();
        $sertifikasi = Sertifikasi::where('kode', '!=', 'NDT-UT')->get();

        foreach (range(1, 25) as $i) {
            $karyawan = Karyawan::create([
                'nip'           => 'GK' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'nama'          => fake()->name(),
                'jenis_kelamin' => fake()->randomElement(['L', 'L', 'L', 'P']),
                'tanggal_lahir' => fake()->dateTimeBetween('-55 years', '-20 years'),
                'no_hp'         => '08' . fake()->numerify('##########'),
                'email'         => fake()->unique()->safeEmail(),
                'alamat'        => fake()->address(),
                'tanggal_masuk' => fake()->dateTimeBetween('-12 years', 'now'),
                'status_kerja'  => fake()->randomElement(['Tetap', 'Kontrak', 'Harian']),
                'departemen_id' => $departemen->random()->id,
                'jabatan_id'    => $jabatan->random()->id,
            ]);

            // 3 karyawan terakhir sengaja tanpa detail (demo LEFT/RIGHT JOIN)
            if ($i <= 22) {
                $karyawan->detail()->create([
                    'no_ktp'      => fake()->unique()->numerify('35##############'),
                    'npwp'        => fake()->numerify('##.###.###.#-###.###'),
                    'no_bpjs'     => fake()->numerify('#############'),
                    'nama_bank'   => fake()->randomElement(['BRI', 'BNI', 'Mandiri', 'BCA']),
                    'no_rekening' => fake()->numerify('##########'),
                ]);
            }

            foreach ($sertifikasi->random(rand(0, 2)) as $s) {
                $terbit = Carbon::instance(fake()->dateTimeBetween('-3 years', '-1 month'));
                $karyawan->sertifikasi()->attach($s->id, [
                    'no_sertifikat'      => $s->kode . '/' . fake()->numerify('####') . '/' . $terbit->year,
                    'tanggal_terbit'     => $terbit,
                    'tanggal_kadaluarsa' => $terbit->copy()->addYears(2),
                ]);
            }
        }
    }
}
```

Jalankan:
```bash
php artisan migrate:fresh --seed
```
Cek di phpMyAdmin — semua tabel, PK, FK (tab *Structure → Relation view*), dan data dummy sudah ada.

---

## 9. Middleware role admin

**`app/Http/Middleware/AdminOnly.php`**
```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user()?->isAdmin()) {
            abort(403, 'Hanya admin HRD yang boleh mengubah data.');
        }
        return $next($request);
    }
}
```

Daftarkan di **`bootstrap/app.php`**:
```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'admin' => \App\Http\Middleware\AdminOnly::class,
    ]);
})
```

Supaya pagination memakai gaya Bootstrap, edit **`app/Providers/AppServiceProvider.php`**:
```php
use Illuminate\Pagination\Paginator;

public function boot(): void
{
    Paginator::useBootstrapFive();
}
```

---

## 10. Controller

### 10.1 `AuthController.php`
```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
```

### 10.2 `DashboardController.php` (agregasi + visualisasi)
```php
<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Karyawan;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $totalKaryawan   = Karyawan::count();
        $totalDepartemen = Departemen::count();

        $gaji = DB::table('karyawan')
            ->join('jabatan', 'jabatan.id', '=', 'karyawan.jabatan_id')
            ->selectRaw('SUM(jabatan.gaji_pokok + jabatan.tunjangan) AS total,
                         AVG(jabatan.gaji_pokok) AS rata,
                         MIN(jabatan.gaji_pokok) AS terendah,
                         MAX(jabatan.gaji_pokok) AS tertinggi')
            ->first();

        $perDepartemen = Departemen::withCount('karyawan')->orderBy('nama')->get();

        $perStatus = Karyawan::select('status_kerja', DB::raw('COUNT(*) AS jumlah'))
            ->groupBy('status_kerja')
            ->pluck('jumlah', 'status_kerja');

        $sertifikatHabis = DB::table('karyawan_sertifikasi')
            ->join('karyawan', 'karyawan.id', '=', 'karyawan_sertifikasi.karyawan_id')
            ->join('sertifikasi', 'sertifikasi.id', '=', 'karyawan_sertifikasi.sertifikasi_id')
            ->whereDate('karyawan_sertifikasi.tanggal_kadaluarsa', '<=', now()->addDays(90))
            ->orderBy('karyawan_sertifikasi.tanggal_kadaluarsa')
            ->select('karyawan.id', 'karyawan.nama AS nama_karyawan',
                     'sertifikasi.nama AS nama_sertifikasi',
                     'karyawan_sertifikasi.tanggal_kadaluarsa')
            ->limit(10)
            ->get();

        return view('dashboard', compact(
            'totalKaryawan', 'totalDepartemen', 'gaji',
            'perDepartemen', 'perStatus', 'sertifikatHabis'
        ));
    }
}
```

### 10.3 `KaryawanController.php` (CRUD utama + relasi 1:1 & M:N)
```php
<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\Sertifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class KaryawanController extends Controller
{
    public function index(Request $request)
    {
        $karyawan = Karyawan::with(['departemen', 'jabatan'])
            ->when($request->cari, fn ($q, $cari) => $q->where(fn ($w) => $w
                ->where('nama', 'like', "%{$cari}%")
                ->orWhere('nip', 'like', "%{$cari}%")))
            ->when($request->departemen_id, fn ($q, $id) => $q->where('departemen_id', $id))
            ->when($request->status, fn ($q, $s) => $q->where('status_kerja', $s))
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        $departemen = Departemen::orderBy('nama')->get();

        return view('karyawan.index', compact('karyawan', 'departemen'));
    }

    public function create()
    {
        return view('karyawan.form', $this->formData(new Karyawan()));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules());

        DB::transaction(function () use ($data) {
            $karyawan = Karyawan::create(Arr::except($data, 'detail'));
            $karyawan->detail()->create($data['detail']);
        });

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function show(Karyawan $karyawan)
    {
        $karyawan->load(['departemen', 'jabatan', 'detail', 'sertifikasi']);
        $semuaSertifikasi = Sertifikasi::orderBy('nama')->get();

        return view('karyawan.show', compact('karyawan', 'semuaSertifikasi'));
    }

    public function edit(Karyawan $karyawan)
    {
        $karyawan->load('detail');
        return view('karyawan.form', $this->formData($karyawan));
    }

    public function update(Request $request, Karyawan $karyawan)
    {
        $data = $request->validate($this->rules($karyawan));

        DB::transaction(function () use ($data, $karyawan) {
            $karyawan->update(Arr::except($data, 'detail'));
            $karyawan->detail()->updateOrCreate([], $data['detail']);
        });

        return redirect()->route('karyawan.show', $karyawan)->with('success', 'Data karyawan diperbarui.');
    }

    public function destroy(Karyawan $karyawan)
    {
        $karyawan->delete(); // detail & sertifikasinya ikut terhapus (ON DELETE CASCADE)
        return redirect()->route('karyawan.index')->with('success', 'Karyawan dihapus.');
    }

    // ---- Many-to-Many: kelola sertifikasi karyawan ----
    public function tambahSertifikasi(Request $request, Karyawan $karyawan)
    {
        $data = $request->validate([
            'sertifikasi_id'     => ['required', 'exists:sertifikasi,id',
                Rule::unique('karyawan_sertifikasi')->where('karyawan_id', $karyawan->id)],
            'no_sertifikat'      => 'required|max:50',
            'tanggal_terbit'     => 'required|date',
            'tanggal_kadaluarsa' => 'nullable|date|after:tanggal_terbit',
        ], ['sertifikasi_id.unique' => 'Karyawan sudah memiliki sertifikasi ini.']);

        $karyawan->sertifikasi()->attach($data['sertifikasi_id'], Arr::except($data, 'sertifikasi_id'));

        return back()->with('success', 'Sertifikasi ditambahkan.');
    }

    public function hapusSertifikasi(Karyawan $karyawan, Sertifikasi $sertifikasi)
    {
        $karyawan->sertifikasi()->detach($sertifikasi->id);
        return back()->with('success', 'Sertifikasi dilepas dari karyawan.');
    }

    // ---- helper ----
    private function formData(Karyawan $karyawan): array
    {
        return [
            'karyawan'   => $karyawan,
            'departemen' => Departemen::orderBy('nama')->get(),
            'jabatan'    => Jabatan::orderBy('nama')->get(),
        ];
    }

    private function rules(?Karyawan $karyawan = null): array
    {
        $id       = $karyawan?->id;
        $detailId = $karyawan?->detail?->id;

        return [
            'nip'                => ['required', 'max:20', Rule::unique('karyawan', 'nip')->ignore($id)],
            'nama'               => 'required|max:100',
            'jenis_kelamin'      => 'required|in:L,P',
            'tanggal_lahir'      => 'required|date|before:today',
            'no_hp'              => 'nullable|max:20',
            'email'              => ['required', 'email', 'max:100', Rule::unique('karyawan', 'email')->ignore($id)],
            'alamat'             => 'nullable',
            'tanggal_masuk'      => 'required|date',
            'status_kerja'       => 'required|in:Tetap,Kontrak,Harian',
            'departemen_id'      => 'required|exists:departemen,id',
            'jabatan_id'         => 'required|exists:jabatan,id',
            'detail.no_ktp'      => ['required', 'digits:16', Rule::unique('detail_karyawan', 'no_ktp')->ignore($detailId)],
            'detail.npwp'        => 'nullable|max:20',
            'detail.no_bpjs'     => 'nullable|max:20',
            'detail.nama_bank'   => 'nullable|max:50',
            'detail.no_rekening' => 'nullable|max:30',
        ];
    }
}
```

### 10.4 `DepartemenController.php` (CRUD master)
```php
<?php

namespace App\Http\Controllers;

use App\Models\Departemen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DepartemenController extends Controller
{
    public function index()
    {
        $departemen = Departemen::withCount('karyawan')->orderBy('nama')->get();
        return view('departemen.index', compact('departemen'));
    }

    public function create()
    {
        return view('departemen.form', ['departemen' => new Departemen()]);
    }

    public function store(Request $request)
    {
        Departemen::create($request->validate($this->rules()));
        return redirect()->route('departemen.index')->with('success', 'Departemen ditambahkan.');
    }

    public function edit(Departemen $departemen)
    {
        return view('departemen.form', compact('departemen'));
    }

    public function update(Request $request, Departemen $departemen)
    {
        $departemen->update($request->validate($this->rules($departemen)));
        return redirect()->route('departemen.index')->with('success', 'Departemen diperbarui.');
    }

    public function destroy(Departemen $departemen)
    {
        if ($departemen->karyawan()->exists()) {
            return back()->with('error', 'Departemen masih memiliki karyawan, tidak bisa dihapus.');
        }
        $departemen->delete();
        return redirect()->route('departemen.index')->with('success', 'Departemen dihapus.');
    }

    private function rules(?Departemen $d = null): array
    {
        return [
            'kode'   => ['required', 'max:10', Rule::unique('departemen', 'kode')->ignore($d?->id)],
            'nama'   => 'required|max:100',
            'lokasi' => 'nullable|max:100',
        ];
    }
}
```

### 10.5 `JabatanController.php` & `SertifikasiController.php`
Pola **sama persis** dengan `DepartemenController`, cukup ganti:

| | JabatanController | SertifikasiController |
|---|---|---|
| Model / variabel | `Jabatan $jabatan` | `Sertifikasi $sertifikasi` |
| `index()` | `Jabatan::withCount('karyawan')->orderBy('nama')->get()` | `Sertifikasi::withCount('karyawan')->orderBy('nama')->get()` |
| `rules()` | `'nama' => 'required\|max:100', 'gaji_pokok' => 'required\|numeric\|min:0', 'tunjangan' => 'nullable\|numeric\|min:0'` | `'kode' => [... unique('sertifikasi','kode') ...], 'nama' => 'required\|max:100', 'penerbit' => 'required\|max:100'` |
| Cek sebelum hapus | `$jabatan->karyawan()->exists()` | tidak perlu (pivot ikut CASCADE) |
| View | `jabatan.index`, `jabatan.form` | `sertifikasi.index`, `sertifikasi.form` |

---

## 11. Routes

Ganti seluruh isi **`routes/web.php`**:
```php
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartemenController;
use App\Http\Controllers\JabatanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\SertifikasiController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    // ADMIN: tambah/ubah/hapus — didaftarkan LEBIH DULU agar /karyawan/create
    // tidak tertangkap oleh route /karyawan/{karyawan}
    Route::middleware('admin')->group(function () {
        Route::resource('karyawan', KaryawanController::class)
            ->except(['index', 'show'])->parameters(['karyawan' => 'karyawan']);
        Route::post('karyawan/{karyawan}/sertifikasi', [KaryawanController::class, 'tambahSertifikasi'])
            ->name('karyawan.sertifikasi.store');
        Route::delete('karyawan/{karyawan}/sertifikasi/{sertifikasi}', [KaryawanController::class, 'hapusSertifikasi'])
            ->name('karyawan.sertifikasi.destroy');

        Route::resource('departemen', DepartemenController::class)
            ->except(['index', 'show'])->parameters(['departemen' => 'departemen']);
        Route::resource('jabatan', JabatanController::class)
            ->except(['index', 'show'])->parameters(['jabatan' => 'jabatan']);
        Route::resource('sertifikasi', SertifikasiController::class)
            ->except(['index', 'show'])->parameters(['sertifikasi' => 'sertifikasi']);
    });

    // SEMUA USER LOGIN: lihat data
    Route::resource('karyawan', KaryawanController::class)
        ->only(['index', 'show'])->parameters(['karyawan' => 'karyawan']);
    Route::get('departemen', [DepartemenController::class, 'index'])->name('departemen.index');
    Route::get('jabatan', [JabatanController::class, 'index'])->name('jabatan.index');
    Route::get('sertifikasi', [SertifikasiController::class, 'index'])->name('sertifikasi.index');
});
```
> `->parameters([...])` diperlukan karena Laravel mencoba men-"singular"-kan nama dalam bahasa Inggris (mis. `departemen` bisa berubah jadi `departeman`).

Cek daftar route: `php artisan route:list`

---

## 12. Views (Blade + Bootstrap)

### 12.1 `resources/views/layouts/app.blade.php`
```blade
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard') · SIM Karyawan Galangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --navy: #0b3d5c; }
        .navbar { background: var(--navy); }
        .card { border: 0; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .table th { white-space: nowrap; }
    </style>
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('dashboard') }}">
            <i class="bi bi-life-preserver"></i> SIM Karyawan
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}" href="{{ route('karyawan.index') }}"><i class="bi bi-people"></i> Karyawan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('departemen.*') ? 'active' : '' }}" href="{{ route('departemen.index') }}"><i class="bi bi-diagram-3"></i> Departemen</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('jabatan.*') ? 'active' : '' }}" href="{{ route('jabatan.index') }}"><i class="bi bi-briefcase"></i> Jabatan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('sertifikasi.*') ? 'active' : '' }}" href="{{ route('sertifikasi.index') }}"><i class="bi bi-award"></i> Sertifikasi</a></li>
            </ul>
            <span class="navbar-text text-white-50 me-3">
                {{ auth()->user()->name }} <span class="badge bg-light text-dark">{{ auth()->user()->role }}</span>
            </span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="btn btn-outline-light btn-sm"><i class="bi bi-box-arrow-right"></i> Logout</button>
            </form>
        </div>
    </div>
</nav>

<main class="container py-4">
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
```

### 12.2 `resources/views/auth/login.blade.php`
```blade
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login · SIM Karyawan Galangan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="d-flex align-items-center min-vh-100" style="background:#0b3d5c">
<div class="container" style="max-width:400px">
    <div class="card p-4">
        <h4 class="mb-1">SIM Karyawan</h4>
        <p class="text-muted mb-4">PT Galangan Kapal — silakan login</p>
        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                       class="form-control @error('email') is-invalid @enderror" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Ingat saya</label>
            </div>
            <button class="btn btn-primary w-100">Masuk</button>
        </form>
        <small class="text-muted mt-3">Demo: admin@galangan.test / password</small>
    </div>
</div>
</body>
</html>
```

### 12.3 `resources/views/dashboard.blade.php`
```blade
@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<h4 class="mb-4">Dashboard SDM</h4>

<div class="row g-3 mb-4">
    <div class="col-md-3"><div class="card p-3">
        <small class="text-muted">Total karyawan</small>
        <h3 class="mb-0">{{ $totalKaryawan }}</h3></div></div>
    <div class="col-md-3"><div class="card p-3">
        <small class="text-muted">Departemen</small>
        <h3 class="mb-0">{{ $totalDepartemen }}</h3></div></div>
    <div class="col-md-3"><div class="card p-3">
        <small class="text-muted">Total beban gaji / bulan</small>
        <h5 class="mb-0">Rp {{ number_format($gaji->total ?? 0, 0, ',', '.') }}</h5></div></div>
    <div class="col-md-3"><div class="card p-3">
        <small class="text-muted">Rata-rata gaji pokok</small>
        <h5 class="mb-0">Rp {{ number_format($gaji->rata ?? 0, 0, ',', '.') }}</h5>
        <small class="text-muted">Min {{ number_format($gaji->terendah ?? 0, 0, ',', '.') }} · Max {{ number_format($gaji->tertinggi ?? 0, 0, ',', '.') }}</small>
    </div></div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8"><div class="card p-3">
        <h6>Jumlah karyawan per departemen</h6>
        <canvas id="chartDept" height="120"></canvas></div></div>
    <div class="col-lg-4"><div class="card p-3">
        <h6>Komposisi status kerja</h6>
        <canvas id="chartStatus"></canvas></div></div>
</div>

<div class="card p-3">
    <h6><i class="bi bi-exclamation-triangle text-warning"></i> Sertifikat habis / akan habis (≤ 90 hari)</h6>
    <table class="table table-sm mb-0">
        <thead><tr><th>Karyawan</th><th>Sertifikasi</th><th>Kedaluwarsa</th><th>Status</th></tr></thead>
        <tbody>
        @forelse ($sertifikatHabis as $s)
            @php $tgl = \Illuminate\Support\Carbon::parse($s->tanggal_kadaluarsa); @endphp
            <tr>
                <td><a href="{{ route('karyawan.show', $s->id) }}">{{ $s->nama_karyawan }}</a></td>
                <td>{{ $s->nama_sertifikasi }}</td>
                <td>{{ $tgl->format('d M Y') }}</td>
                <td>
                    @if ($tgl->isPast()) <span class="badge bg-danger">Sudah habis</span>
                    @else <span class="badge bg-warning text-dark">{{ (int) now()->diffInDays($tgl) }} hari lagi</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="4" class="text-muted">Tidak ada sertifikat yang perlu diperpanjang.</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('chartDept'), {
    type: 'bar',
    data: {
        labels: @json($perDepartemen->pluck('nama')),
        datasets: [{ label: 'Karyawan', data: @json($perDepartemen->pluck('karyawan_count')), backgroundColor: '#0b3d5c' }]
    },
    options: { plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
});
new Chart(document.getElementById('chartStatus'), {
    type: 'doughnut',
    data: {
        labels: @json($perStatus->keys()),
        datasets: [{ data: @json($perStatus->values()), backgroundColor: ['#0b3d5c', '#1d9e75', '#ef9f27'] }]
    }
});
</script>
@endpush
```

### 12.4 `resources/views/karyawan/index.blade.php`
```blade
@extends('layouts.app')
@section('title', 'Data Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Karyawan</h4>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
    @endif
</div>

<form class="card p-3 mb-3" method="GET">
    <div class="row g-2">
        <div class="col-md-5"><input name="cari" value="{{ request('cari') }}" class="form-control" placeholder="Cari nama / NIP..."></div>
        <div class="col-md-3">
            <select name="departemen_id" class="form-select">
                <option value="">Semua departemen</option>
                @foreach ($departemen as $d)
                    <option value="{{ $d->id }}" @selected(request('departemen_id') == $d->id)>{{ $d->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select name="status" class="form-select">
                <option value="">Semua status</option>
                @foreach (['Tetap', 'Kontrak', 'Harian'] as $s)
                    <option @selected(request('status') == $s)>{{ $s }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-grid"><button class="btn btn-outline-primary"><i class="bi bi-search"></i> Filter</button></div>
    </div>
</form>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr><th>NIP</th><th>Nama</th><th>Departemen</th><th>Jabatan</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($karyawan as $k)
                <tr>
                    <td>{{ $k->nip }}</td>
                    <td>{{ $k->nama }}</td>
                    <td>{{ $k->departemen->nama }}</td>
                    <td>{{ $k->jabatan->nama }}</td>
                    <td><span class="badge bg-{{ ['Tetap' => 'success', 'Kontrak' => 'primary', 'Harian' => 'secondary'][$k->status_kerja] }}">{{ $k->status_kerja }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('karyawan.show', $k) }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-eye"></i></a>
                        @if (auth()->user()->isAdmin())
                            <a href="{{ route('karyawan.edit', $k) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                            <form action="{{ route('karyawan.destroy', $k) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus {{ $k->nama }}?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Data tidak ditemukan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $karyawan->links() }}</div>
@endsection
```

### 12.5 `resources/views/karyawan/form.blade.php` (dipakai untuk Tambah & Edit)
```blade
@extends('layouts.app')
@section('title', $karyawan->exists ? 'Edit Karyawan' : 'Tambah Karyawan')

@section('content')
<h4 class="mb-3">{{ $karyawan->exists ? 'Edit Karyawan' : 'Tambah Karyawan' }}</h4>

<form method="POST" action="{{ $karyawan->exists ? route('karyawan.update', $karyawan) : route('karyawan.store') }}">
    @csrf
    @if ($karyawan->exists) @method('PUT') @endif

    <div class="card p-4 mb-3">
        <h6 class="mb-3">Data kepegawaian</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">NIP</label>
                <input name="nip" value="{{ old('nip', $karyawan->nip) }}" class="form-control @error('nip') is-invalid @enderror">
                @error('nip')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-8">
                <label class="form-label">Nama lengkap</label>
                <input name="nama" value="{{ old('nama', $karyawan->nama) }}" class="form-control @error('nama') is-invalid @enderror">
                @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jenis kelamin</label>
                <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                    <option value="L" @selected(old('jenis_kelamin', $karyawan->jenis_kelamin) == 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $karyawan->jenis_kelamin) == 'P')>Perempuan</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $karyawan->tanggal_lahir?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_lahir') is-invalid @enderror">
                @error('tanggal_lahir')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Tanggal masuk</label>
                <input type="date" name="tanggal_masuk" value="{{ old('tanggal_masuk', $karyawan->tanggal_masuk?->format('Y-m-d')) }}"
                       class="form-control @error('tanggal_masuk') is-invalid @enderror">
                @error('tanggal_masuk')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Departemen</label>
                <select name="departemen_id" class="form-select @error('departemen_id') is-invalid @enderror">
                    <option value="">-- pilih --</option>
                    @foreach ($departemen as $d)
                        <option value="{{ $d->id }}" @selected(old('departemen_id', $karyawan->departemen_id) == $d->id)>{{ $d->nama }}</option>
                    @endforeach
                </select>
                @error('departemen_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Jabatan</label>
                <select name="jabatan_id" class="form-select @error('jabatan_id') is-invalid @enderror">
                    <option value="">-- pilih --</option>
                    @foreach ($jabatan as $j)
                        <option value="{{ $j->id }}" @selected(old('jabatan_id', $karyawan->jabatan_id) == $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
                @error('jabatan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">Status kerja</label>
                <select name="status_kerja" class="form-select">
                    @foreach (['Tetap', 'Kontrak', 'Harian'] as $s)
                        <option @selected(old('status_kerja', $karyawan->status_kerja) == $s)>{{ $s }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email', $karyawan->email) }}" class="form-control @error('email') is-invalid @enderror">
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-6">
                <label class="form-label">No. HP</label>
                <input name="no_hp" value="{{ old('no_hp', $karyawan->no_hp) }}" class="form-control">
            </div>
            <div class="col-12">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $karyawan->alamat) }}</textarea>
            </div>
        </div>
    </div>

    <div class="card p-4 mb-3">
        <h6 class="mb-3">Data pribadi & payroll (tabel <code>detail_karyawan</code>, relasi 1:1)</h6>
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label">No. KTP (16 digit)</label>
                <input name="detail[no_ktp]" value="{{ old('detail.no_ktp', $karyawan->detail?->no_ktp) }}"
                       class="form-control @error('detail.no_ktp') is-invalid @enderror">
                @error('detail.no_ktp')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label">NPWP</label>
                <input name="detail[npwp]" value="{{ old('detail.npwp', $karyawan->detail?->npwp) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label">No. BPJS</label>
                <input name="detail[no_bpjs]" value="{{ old('detail.no_bpjs', $karyawan->detail?->no_bpjs) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">Nama bank</label>
                <input name="detail[nama_bank]" value="{{ old('detail.nama_bank', $karyawan->detail?->nama_bank) }}" class="form-control">
            </div>
            <div class="col-md-6">
                <label class="form-label">No. rekening</label>
                <input name="detail[no_rekening]" value="{{ old('detail.no_rekening', $karyawan->detail?->no_rekening) }}" class="form-control">
            </div>
        </div>
    </div>

    <button class="btn btn-primary"><i class="bi bi-save"></i> Simpan</button>
    <a href="{{ route('karyawan.index') }}" class="btn btn-light">Batal</a>
</form>
@endsection
```

### 12.6 `resources/views/karyawan/show.blade.php` (detail + kelola sertifikasi M:N)
```blade
@extends('layouts.app')
@section('title', $karyawan->nama)

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ $karyawan->nama }} <small class="text-muted">{{ $karyawan->nip }}</small></h4>
    <div>
        <a href="{{ route('karyawan.index') }}" class="btn btn-light">Kembali</a>
        @if (auth()->user()->isAdmin())
            <a href="{{ route('karyawan.edit', $karyawan) }}" class="btn btn-primary"><i class="bi bi-pencil"></i> Edit</a>
        @endif
    </div>
</div>

<div class="row g-3 mb-3">
    <div class="col-lg-6"><div class="card p-3 h-100">
        <h6>Kepegawaian</h6>
        <dl class="row mb-0">
            <dt class="col-5">Departemen</dt><dd class="col-7">{{ $karyawan->departemen->nama }}</dd>
            <dt class="col-5">Jabatan</dt><dd class="col-7">{{ $karyawan->jabatan->nama }}</dd>
            <dt class="col-5">Status</dt><dd class="col-7">{{ $karyawan->status_kerja }}</dd>
            <dt class="col-5">Tanggal masuk</dt><dd class="col-7">{{ $karyawan->tanggal_masuk->format('d M Y') }}</dd>
            <dt class="col-5">Gaji pokok</dt><dd class="col-7">Rp {{ number_format($karyawan->jabatan->gaji_pokok, 0, ',', '.') }}</dd>
            <dt class="col-5">Email</dt><dd class="col-7">{{ $karyawan->email }}</dd>
            <dt class="col-5">No. HP</dt><dd class="col-7">{{ $karyawan->no_hp ?? '-' }}</dd>
        </dl>
    </div></div>
    <div class="col-lg-6"><div class="card p-3 h-100">
        <h6>Data pribadi</h6>
        @if ($karyawan->detail)
            <dl class="row mb-0">
                <dt class="col-5">No. KTP</dt><dd class="col-7">{{ $karyawan->detail->no_ktp }}</dd>
                <dt class="col-5">NPWP</dt><dd class="col-7">{{ $karyawan->detail->npwp ?? '-' }}</dd>
                <dt class="col-5">BPJS</dt><dd class="col-7">{{ $karyawan->detail->no_bpjs ?? '-' }}</dd>
                <dt class="col-5">Rekening</dt><dd class="col-7">{{ $karyawan->detail->nama_bank }} {{ $karyawan->detail->no_rekening }}</dd>
            </dl>
        @else
            <p class="text-muted mb-0">Belum dilengkapi.</p>
        @endif
    </div></div>
</div>

<div class="card p-3">
    <h6>Sertifikasi kompetensi</h6>
    <table class="table table-sm align-middle">
        <thead><tr><th>Sertifikasi</th><th>No. sertifikat</th><th>Terbit</th><th>Kedaluwarsa</th><th></th></tr></thead>
        <tbody>
        @forelse ($karyawan->sertifikasi as $s)
            <tr>
                <td>{{ $s->nama }} <small class="text-muted">({{ $s->penerbit }})</small></td>
                <td>{{ $s->pivot->no_sertifikat }}</td>
                <td>{{ $s->pivot->tanggal_terbit }}</td>
                <td>{{ $s->pivot->tanggal_kadaluarsa ?? '-' }}</td>
                <td class="text-end">
                    @if (auth()->user()->isAdmin())
                        <form method="POST" action="{{ route('karyawan.sertifikasi.destroy', [$karyawan, $s]) }}"
                              onsubmit="return confirm('Lepas sertifikasi ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-x-lg"></i></button>
                        </form>
                    @endif
                </td>
            </tr>
        @empty
            <tr><td colspan="5" class="text-muted">Belum ada sertifikasi.</td></tr>
        @endforelse
        </tbody>
    </table>

    @if (auth()->user()->isAdmin())
        <form method="POST" action="{{ route('karyawan.sertifikasi.store', $karyawan) }}" class="row g-2">
            @csrf
            <div class="col-md-4">
                <select name="sertifikasi_id" class="form-select @error('sertifikasi_id') is-invalid @enderror">
                    @foreach ($semuaSertifikasi as $s)
                        <option value="{{ $s->id }}">{{ $s->nama }}</option>
                    @endforeach
                </select>
                @error('sertifikasi_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3"><input name="no_sertifikat" class="form-control" placeholder="No. sertifikat" required></div>
            <div class="col-md-2"><input type="date" name="tanggal_terbit" class="form-control" required title="Tanggal terbit"></div>
            <div class="col-md-2"><input type="date" name="tanggal_kadaluarsa" class="form-control" title="Tanggal kedaluwarsa"></div>
            <div class="col-md-1 d-grid"><button class="btn btn-success"><i class="bi bi-plus-lg"></i></button></div>
        </form>
    @endif
</div>
@endsection
```

### 12.7 `resources/views/departemen/index.blade.php`
```blade
@extends('layouts.app')
@section('title', 'Departemen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Departemen</h4>
    @if (auth()->user()->isAdmin())
        <a href="{{ route('departemen.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg"></i> Tambah</a>
    @endif
</div>
<div class="card">
    <table class="table table-hover align-middle mb-0">
        <thead class="table-light"><tr><th>Kode</th><th>Nama</th><th>Lokasi</th><th>Jumlah karyawan</th><th class="text-end">Aksi</th></tr></thead>
        <tbody>
        @foreach ($departemen as $d)
            <tr>
                <td>{{ $d->kode }}</td>
                <td>{{ $d->nama }}</td>
                <td>{{ $d->lokasi ?? '-' }}</td>
                <td>{{ $d->karyawan_count }}</td>
                <td class="text-end text-nowrap">
                    @if (auth()->user()->isAdmin())
                        <a href="{{ route('departemen.edit', $d) }}" class="btn btn-sm btn-outline-primary"><i class="bi bi-pencil"></i></a>
                        <form action="{{ route('departemen.destroy', $d) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus departemen {{ $d->nama }}?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    @endif
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>
@endsection
```

### 12.8 `resources/views/departemen/form.blade.php`
```blade
@extends('layouts.app')
@section('title', $departemen->exists ? 'Edit Departemen' : 'Tambah Departemen')

@section('content')
<h4 class="mb-3">{{ $departemen->exists ? 'Edit Departemen' : 'Tambah Departemen' }}</h4>
<form method="POST" class="card p-4" style="max-width:600px"
      action="{{ $departemen->exists ? route('departemen.update', $departemen) : route('departemen.store') }}">
    @csrf
    @if ($departemen->exists) @method('PUT') @endif

    <div class="mb-3">
        <label class="form-label">Kode</label>
        <input name="kode" value="{{ old('kode', $departemen->kode) }}" class="form-control @error('kode') is-invalid @enderror">
        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input name="nama" value="{{ old('nama', $departemen->nama) }}" class="form-control @error('nama') is-invalid @enderror">
        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
    <div class="mb-3">
        <label class="form-label">Lokasi</label>
        <input name="lokasi" value="{{ old('lokasi', $departemen->lokasi) }}" class="form-control">
    </div>
    <div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('departemen.index') }}" class="btn btn-light">Batal</a>
    </div>
</form>
@endsection
```

### 12.9 Jabatan & Sertifikasi
Salin `departemen/index.blade.php` dan `departemen/form.blade.php` ke folder `jabatan/` dan `sertifikasi/`, lalu ganti:
- `$departemen`/`$d` → `$jabatan`/`$j` (atau `$sertifikasi`/`$s`), nama route `departemen.*` → `jabatan.*` / `sertifikasi.*`.
- Kolom jabatan: `nama`, `gaji_pokok` (`type="number"`), `tunjangan`; tampilkan dengan `number_format(..., 0, ',', '.')`.
- Kolom sertifikasi: `kode`, `nama`, `penerbit`.

---

## 13. Menjalankan aplikasi

```bash
php artisan migrate:fresh --seed   # buat ulang tabel + dummy data
php artisan serve                  # http://127.0.0.1:8000
```
Alternatif tanpa `serve`: klik **Start All** di Laragon lalu buka `http://sim-karyawan.test` (Laragon membuat virtual host otomatis; jika belum muncul, klik kanan → *Apache → Reload*).

Akun demo:
| Email | Password | Role |
|---|---|---|
| admin@galangan.test | password | admin (CRUD penuh) |
| manajer@galangan.test | password | manajer (read-only) |

**Skenario uji (untuk video & laporan):**
1. Login sebagai admin → lihat dashboard & grafik.
2. Tambah karyawan baru (isi juga KTP) → muncul di tabel.
3. Coba simpan NIP/KTP yang sama → muncul pesan validasi.
4. Edit karyawan → ubah jabatan → cek dashboard (total gaji berubah).
5. Buka detail karyawan → tambah sertifikasi dengan tanggal kedaluwarsa bulan depan → muncul di peringatan dashboard.
6. Hapus departemen yang masih berisi karyawan → ditolak; hapus departemen “Riset & Desain” → berhasil.
7. Hapus karyawan → detail & sertifikasinya ikut terhapus (cek di phpMyAdmin).
8. Logout, login sebagai manajer → tombol Tambah/Edit/Hapus tidak muncul; akses `/karyawan/create` manual → 403.

---

## 14. Dokumentasi query SQL (untuk laporan)

Jalankan di phpMyAdmin → database `sim_karyawan` → tab **SQL**, lalu **screenshot query + hasilnya** satu per satu.

### a. Query dasar
```sql
-- SELECT
SELECT nip, nama, status_kerja FROM karyawan ORDER BY nama;

-- INSERT
INSERT INTO karyawan (nip, nama, jenis_kelamin, tanggal_lahir, email, tanggal_masuk,
                      status_kerja, departemen_id, jabatan_id, created_at, updated_at)
VALUES ('GK9001', 'Budi Santoso', 'L', '1995-04-12', 'budi.santoso@galangan.test',
        '2024-01-15', 'Kontrak', 1, 3, NOW(), NOW());

-- UPDATE
UPDATE karyawan SET status_kerja = 'Tetap', updated_at = NOW() WHERE nip = 'GK9001';

-- DELETE
DELETE FROM karyawan WHERE nip = 'GK9001';
```

### b. Fungsi agregasi
```sql
SELECT COUNT(*) AS total_karyawan FROM karyawan;

SELECT SUM(j.gaji_pokok + j.tunjangan) AS total_beban_gaji
FROM karyawan k JOIN jabatan j ON j.id = k.jabatan_id;

SELECT AVG(j.gaji_pokok) AS rata_gaji
FROM karyawan k JOIN jabatan j ON j.id = k.jabatan_id;

SELECT MIN(tanggal_masuk) AS karyawan_terlama, MAX(tanggal_masuk) AS karyawan_terbaru FROM karyawan;

SELECT MIN(gaji_pokok) AS gaji_terendah, MAX(gaji_pokok) AS gaji_tertinggi FROM jabatan;
```

### c. WHERE & GROUP BY
```sql
-- WHERE: karyawan kontrak di departemen Hull
SELECT k.nip, k.nama
FROM karyawan k JOIN departemen d ON d.id = k.departemen_id
WHERE k.status_kerja = 'Kontrak' AND d.kode = 'HUL';

-- GROUP BY: jumlah karyawan per status
SELECT status_kerja, COUNT(*) AS jumlah FROM karyawan GROUP BY status_kerja;

-- GROUP BY + HAVING: departemen dengan > 3 karyawan dan total gajinya
SELECT d.nama, COUNT(k.id) AS jumlah, SUM(j.gaji_pokok) AS total_gaji
FROM departemen d
JOIN karyawan k ON k.departemen_id = d.id
JOIN jabatan j ON j.id = k.jabatan_id
GROUP BY d.id, d.nama
HAVING COUNT(k.id) > 3;
```

### d. JOIN
```sql
-- INNER JOIN: hanya karyawan yang punya departemen & jabatan (semua)
SELECT k.nip, k.nama, d.nama AS departemen, j.nama AS jabatan
FROM karyawan k
INNER JOIN departemen d ON d.id = k.departemen_id
INNER JOIN jabatan j ON j.id = k.jabatan_id;

-- LEFT JOIN: SEMUA departemen, termasuk yang belum punya karyawan (Riset & Desain → 0)
SELECT d.nama, COUNT(k.id) AS jumlah_karyawan
FROM departemen d
LEFT JOIN karyawan k ON k.departemen_id = d.id
GROUP BY d.id, d.nama;

-- LEFT JOIN: karyawan yang data pribadinya belum lengkap (detail NULL)
SELECT k.nip, k.nama, dk.no_ktp
FROM karyawan k
LEFT JOIN detail_karyawan dk ON dk.karyawan_id = k.id
WHERE dk.id IS NULL;

-- RIGHT JOIN: SEMUA sertifikasi, termasuk yang belum dimiliki siapa pun (NDT-UT → NULL)
SELECT s.nama AS sertifikasi, k.nama AS pemegang
FROM karyawan k
JOIN karyawan_sertifikasi ks ON ks.karyawan_id = k.id
RIGHT JOIN sertifikasi s ON s.id = ks.sertifikasi_id
ORDER BY s.nama;

-- FULL OUTER JOIN (MySQL tidak punya FULL JOIN → disimulasikan dengan UNION)
SELECT k.nama, dk.no_ktp FROM karyawan k LEFT JOIN detail_karyawan dk ON dk.karyawan_id = k.id
UNION
SELECT k.nama, dk.no_ktp FROM karyawan k RIGHT JOIN detail_karyawan dk ON dk.karyawan_id = k.id;

-- Many-to-many: sertifikat yang habis dalam 90 hari
SELECT k.nama, s.nama AS sertifikasi, ks.tanggal_kadaluarsa
FROM karyawan_sertifikasi ks
JOIN karyawan k ON k.id = ks.karyawan_id
JOIN sertifikasi s ON s.id = ks.sertifikasi_id
WHERE ks.tanggal_kadaluarsa <= CURDATE() + INTERVAL 90 DAY
ORDER BY ks.tanggal_kadaluarsa;
```

### e. Hubungan Eloquent ↔ SQL (untuk bab koneksi website)
| Di Laravel | SQL yang dijalankan |
|---|---|
| `Karyawan::paginate(10)` | `SELECT * FROM karyawan LIMIT 10 OFFSET 0` |
| `Karyawan::create($data)` | `INSERT INTO karyawan (...) VALUES (...)` |
| `$karyawan->update($data)` | `UPDATE karyawan SET ... WHERE id = ?` |
| `$karyawan->delete()` | `DELETE FROM karyawan WHERE id = ?` |
| `Departemen::withCount('karyawan')` | `SELECT departemen.*, (SELECT COUNT(*) FROM karyawan WHERE ...) AS karyawan_count` |

Untuk menampilkan SQL asli yang dibuat Laravel, jalankan `php artisan tinker` lalu:
```php
App\Models\Karyawan::where('status_kerja', 'Tetap')->toSql();
```

---

## 15. Export file .sql

**phpMyAdmin:** pilih database `sim_karyawan` → tab **Export** → *Quick*, format **SQL** → **Go**. Simpan sebagai `database/sim_karyawan.sql` di folder project.

**atau terminal Laragon:**
```bash
mysqldump -u root sim_karyawan > database/sim_karyawan.sql
```

---

## 16. Prompt vibe coding dengan Claude (Tahap 1–3)

Jika ingin mengikuti tahapan vibe coding di job sheet (Claude Code / Claude Desktop yang diarahkan ke `C:\laragon\www\sim-karyawan`), contoh prompt:

**Tahap 1 – Informasi**
```
Saya membuat SIM Database Karyawan untuk galangan kapal dengan Laravel + MySQL (Laragon).
Lokasi project: C:\laragon\www\sim-karyawan. Database: sim_karyawan.
Tabel: departemen, jabatan, karyawan, detail_karyawan (1:1), sertifikasi,
karyawan_sertifikasi (pivot M:N). Struktur lengkap ada di README.md.
Role: admin (CRUD penuh), manajer (read-only).
UI: Bootstrap 5, navbar biru navy, tabel rapi, form 2 kolom, dashboard dengan Chart.js.
```

**Tahap 2 – Minta PRD**
```
Buatkan PRD (Product Requirements Document) untuk sistem ini: tujuan, pengguna & role,
daftar fitur (wajib vs tambahan), user flow, kebutuhan data, aturan validasi,
kriteria penerimaan tiap fitur. Jangan menulis kode dulu.
```

**Tahap 3 – Analisis & batasan**
```
Dari PRD tersebut: tambahkan fitur peringatan sertifikat kedaluwarsa dan filter pencarian.
JANGAN: menggunakan React/Vue/Livewire, mengubah nama tabel, menghapus FK,
atau menambahkan package composer selain bawaan Laravel.
Kerjakan bertahap: migration → model → seeder → controller → routes → views,
dan jelaskan setiap file yang dibuat.
```

Catat hasil tiap tahap (PRD, bug yang ditemukan saat uji coba, dan perbaikannya) untuk bagian **Hasil Output**, **Tahapan Uji Testing**, dan **Tambahan Fitur setelah Uji Coba** di laporan.

---

## 17. Checklist pengumpulan

**Laporan**
- [ ] Deskripsi tema & urgensi (bagian 1)
- [ ] ERD (screenshot dari mermaid.live) + penjelasan kardinalitas
- [ ] Relational table (bagian 2.3)
- [ ] Screenshot phpMyAdmin: daftar tabel, *Structure*, *Relation view* (FK), isi data
- [ ] Screenshot setiap query SQL + hasilnya (bagian 14)
- [ ] Penjelasan koneksi database ke website (bagian 5 & 14e)
- [ ] Screenshot website: login, dashboard, daftar karyawan, form tambah/edit, detail + sertifikasi, departemen, jabatan, sertifikasi, pesan validasi, halaman 403 manajer
- [ ] Link video tutorial (ikuti skenario uji di bagian 13)

**File**
- [ ] Folder project (zip **tanpa** folder `vendor` dan `node_modules` — cukup tulis `composer install` di README)
- [ ] `database/sim_karyawan.sql`

---

## 18. Troubleshooting

| Masalah | Solusi |
|---|---|
| `could not find driver` / tetap pakai SQLite | Pastikan `DB_CONNECTION=mysql` di `.env`, lalu `php artisan config:clear` |
| `SQLSTATE[HY000] [1049] Unknown database` | Buat database `sim_karyawan` dulu di phpMyAdmin |
| `Base table or view not found: karyawans` | Model belum diberi `protected $table = 'karyawan';` |
| `Failed to open stream: vendor/autoload.php` (setelah dipindah/di-zip) | Jalankan `composer install` lalu `php artisan key:generate` |
| Error FK saat `migrate` | Urutan file migration salah: departemen & jabatan harus sebelum karyawan. Rename timestamp di nama file agar urut |
| `/karyawan/create` 404 | Route admin harus didaftarkan sebelum route `show` (lihat bagian 11) |
| Pagination tampil aneh | Tambahkan `Paginator::useBootstrapFive()` di `AppServiceProvider` |
| Login berhasil tapi 403 saat tambah data | Akun bukan admin; login pakai `admin@galangan.test` |
| Perubahan `.env` tidak terbaca | `php artisan optimize:clear` |
