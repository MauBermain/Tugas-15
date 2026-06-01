# Panduan Setup & Implementasi Fitur Berita (CRUD 2)

## 📋 Daftar Checklist Pre-Setup

Sebelum memulai, pastikan sudah ada:

- [ ] Database `tugas14` sudah dibuat (atau gunakan nama di `.env`)
- [ ] MySQL Server running di Laragon
- [ ] PHP 8+ installed
- [ ] Laravel 12+ environment ready
- [ ] Composer packages sudah ter-install

---

## 🚀 Langkah Setup

### Step 1: Jalankan Migrations

Migrations akan membuat tabel dan kolom baru:

```bash
cd "c:\laragon\www\Tugas 15"
php artisan migrate
```

**Output yang diharapkan:**

```
Migrated: 2026_05_30_000004_add_featured_image_to_articles_table
Migrated: 2026_05_30_000005_create_tags_table
```

### Step 2: Jalankan Seeder (untuk sample tags)

Seeder akan membuat 8 sample tags untuk testing:

```bash
php artisan db:seed --class=TagSeeder
```

Atau untuk menjalankan semua seeders:

```bash
php artisan db:seed
```

**Tags yang akan dibuat:**

- Berita
- Teknologi
- Pendidikan
- Kesehatan
- Olahraga
- Bisnis
- Hiburan
- Gaya Hidup

### Step 3: Buat Symbolic Link (Penting!)

Ini membuat file di `storage/app/public` bisa diakses dari web:

```bash
php artisan storage:link
```

**Hasil:**

```
The [public/storage] directory has been linked.
```

### Step 4: Setup Permissions (Opsional, untuk Linux/Mac)

```bash
chmod -R 775 storage/app/public
chmod -R 775 bootstrap/cache
```

---

## 🧪 Testing Features

### Test 1: Membuat Artikel Baru dengan Gambar

1. Login ke admin panel: `http://localhost/login`
2. Navigasi ke Admin → Daftar Berita → Tambah Artikel
3. Isi form:
    - **Judul**: "Teknologi AI Terbaru 2026"
    - **Kategori**: (pilih satu)
    - **Tags**: Teknologi, Berita (multiple select)
    - **Ringkasan**: "Perkembangan terbaru AI..."
    - **Gambar Sampul**: Upload gambar (JPEG/PNG, max 2MB)
    - **Isi Berita**: "Konten artikel lengkap..."
    - **Tanggal Publikasi**: Hari ini
4. Klik **Simpan**
5. ✅ Artikel berhasil tersimpan

### Test 2: Akses Halaman Detail Artikel Publik

1. Setelah artikel dibuat, perhatikan slug di tabel (misal: `teknologi-ai-terbaru-2026-1717753200`)
2. Akses di browser: `http://localhost/berita/teknologi-ai-terbaru-2026-1717753200`
3. ✅ Halaman menampilkan:
    - Judul artikel
    - Kategori (badge)
    - Tags (badges)
    - Gambar sampul responsif
    - Isi artikel lengkap
    - Info penulis: Nama, Telepon, Biografi

### Test 3: Update Artikel & Gambar Lama Dihapus

1. Admin panel → Daftar Berita → Edit artikel
2. Upload gambar baru
3. Klik **Perbarui**
4. ✅ Gambar lama terhapus dari storage
5. Verifikasi: Folder `storage/app/public/articles/` - hanya gambar baru yang ada

### Test 4: Delete Artikel & Gambar Terhapus

1. Admin panel → Daftar Berita
2. Klik tombol **Hapus** pada artikel
3. Konfirmasi hapus
4. ✅ Artikel dihapus dari database
5. ✅ Gambar otomatis terhapus dari `storage/app/public/articles/`
6. Verifikasi: Jika coba akses URL detail artikel, hasilnya 404

### Test 5: Edit Artikel - Preview Gambar Lama

1. Admin panel → Daftar Berita → Edit artikel
2. ✅ Gambar saat ini ditampilkan dengan preview
3. Bisa update dengan gambar baru atau kosongkan untuk tidak mengubah
4. Tags sudah ter-select dengan benar

---

## 📁 File Structure Setelah Setup

```
Tugas 15/
├── app/
│   ├── Http/Controllers/
│   │   ├── ArticleController.php          (BARU - Public)
│   │   └── Admin/ArticleController.php    (UPDATED)
│   └── Models/
│       ├── Article.php                    (UPDATED)
│       └── Tag.php                        (BARU)
├── database/
│   ├── migrations/
│   │   ├── 2026_05_30_000004_*           (BARU)
│   │   └── 2026_05_30_000005_*           (BARU)
│   └── seeders/
│       ├── DatabaseSeeder.php            (UPDATED)
│       └── TagSeeder.php                 (BARU)
├── resources/views/
│   ├── articles/
│   │   └── show.blade.php               (BARU)
│   └── admin/articles/
│       ├── create.blade.php             (UPDATED)
│       └── edit.blade.php               (UPDATED)
├── routes/
│   └── web.php                          (UPDATED)
└── storage/app/public/articles/         (Created by system)
    └── [image files will be stored here]
```

---

## 🔍 Troubleshooting

### ❌ "could not find driver" Error

**Problem**: MySQL driver tidak tersedia
**Solution**:

1. Pastikan MySQL server running di Laragon
2. Check `.env` file - pastikan DB_CONNECTION=mysql
3. Coba restart Laragon
4. Jika masih error, gunakan SQLite:
    - Edit `.env`: `DB_CONNECTION=sqlite`
    - Run: `touch database/database.sqlite`

### ❌ "SQLSTATE[HY000]: General error: 1 no such table"

**Problem**: Tabel tidak ada di database
**Solution**: Jalankan migrations

```bash
php artisan migrate
```

### ❌ Gambar tidak muncul di halaman detail

**Problem**: Symbolic link tidak dibuat
**Solution**:

```bash
php artisan storage:link
```

Atau pastikan `public/storage` ada dan mengarah ke `storage/app/public`

### ❌ Upload gambar error "File tidak valid"

**Problem**: Format atau ukuran file tidak sesuai
**Solution**:

- Hanya JPEG, PNG, JPG, GIF yang diizinkan
- Ukuran max 2MB
- Coba dengan gambar lain

### ❌ Profil penulis tidak ada/kosong

**Problem**: Profil belum dibuat untuk user
**Solution**:

1. Pastikan user punya profile record
2. Update profile via dashboard/profile page
3. Atau langsung insert di database:

```sql
INSERT INTO profiles (user_id, phone, bio) VALUES (1, '0812345678', 'Biografi penulis...');
```

---

## 🎨 Customization

### Mengubah Tampilan Halaman Detail Artikel

Edit file: `resources/views/articles/show.blade.php`

**Contoh**: Ubah layout, warna, atau tambahkan fitur:

- Add related articles
- Add comments section
- Add social share buttons
- Customize CSS styling

### Mengubah Validasi Upload Gambar

Edit file: `app/Http/Controllers/Admin/ArticleController.php`

Cari baris:

```php
'featured_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
```

Ubah sesuai kebutuhan (misal: max 5MB = `max:5120`)

### Menambah Field Baru

Untuk menambah field baru ke artikel:

1. Buat migration: `php artisan make:migration add_field_to_articles`
2. Update Article model fillable
3. Update form views (create & edit)
4. Update controller validasi

---

## 📊 Database Schema

### Tabel: articles

```sql
id              INT
user_id         INT (FK to users)
category_id     INT (FK to categories)
title           VARCHAR(255)
slug            VARCHAR(255) UNIQUE
excerpt         VARCHAR(255)
body            TEXT
featured_image  VARCHAR(255) NULLABLE
published_at    TIMESTAMP NULLABLE
created_at      TIMESTAMP
updated_at      TIMESTAMP
```

### Tabel: tags

```sql
id          INT PRIMARY KEY
name        VARCHAR(255)
slug        VARCHAR(255) UNIQUE
created_at  TIMESTAMP
updated_at  TIMESTAMP
```

### Tabel: article_tag (Pivot)

```sql
id          INT PRIMARY KEY
article_id  INT (FK to articles)
tag_id      INT (FK to tags)
created_at  TIMESTAMP
updated_at  TIMESTAMP
```

---

## 🔐 Security Features Implemented

✅ **File Upload Validation**

- MIME type validation (image only)
- File size limit (2MB)
- Stored outside public folder temporarily

✅ **Physical File Deletion**

- Files deleted from storage when article deleted
- Old files deleted when article updated with new image
- Prevents orphaned files

✅ **Access Control**

- Public route for article details (no auth required)
- Admin routes protected with auth middleware
- Only published articles shown in public page

✅ **Data Integrity**

- Foreign keys setup for cascade delete
- Tags synced correctly on update
- Consistent file storage location

---

## 📝 API Reference

### Routes

**Public Routes:**

```
GET /berita/{slug}                  - Show detail artikel
```

**Admin Routes:**

```
GET    /admin/articles              - List articles
POST   /admin/articles              - Store article
GET    /admin/articles/{id}/edit    - Edit form
PUT    /admin/articles/{id}         - Update article
DELETE /admin/articles/{id}         - Delete article
```

### Controller Methods

**ArticleController (Public)**

```php
show($slug)  // Show article detail by slug
```

**Admin\ArticleController**

```php
index()           // List all articles
create()          // Show create form
store()           // Save new article
edit($article)    // Show edit form
update()          // Update article
destroy()         // Delete article
```

---

## ✨ Fitur Lengkap

- ✅ Upload featured image untuk artikel
- ✅ Multiple tags per artikel
- ✅ Detail halaman publik (`/berita/{slug}`)
- ✅ Tampilkan profil penulis dengan lengkap
- ✅ Auto-delete gambar saat artikel dihapus
- ✅ Auto-delete gambar lama saat update
- ✅ Responsive design
- ✅ Bootstrap 5 styling
- ✅ Form validation
- ✅ Error handling

---

## 🤝 Support

Jika ada error atau pertanyaan:

1. Check log di `storage/logs/laravel.log`
2. Enable debug di `.env`: `APP_DEBUG=true`
3. Verifikasi semua migrations sudah dijalankan
4. Pastikan database connected
5. Check file permissions
