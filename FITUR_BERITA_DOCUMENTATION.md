# Dokumentasi Implementasi Fitur Berita (CRUD 2)

## Ringkasan Fitur yang Telah Diimplementasikan

### 1. Frontend Detail Berita (Show Page)

✅ Rute publik `/berita/{slug}` untuk menampilkan detail artikel
✅ Halaman detail dengan:

- Gambar sampul berita responsif dengan `img-fluid`
- Kategori dan daftar tags berita
- Isi lengkap artikel
- Kotak informasi profil penulis (Nama, Telepon, Biografi)

### 2. Keamanan Hapus Berkas

✅ Implementasi otomatis penghapusan file gambar:

- Saat artikel dihapus, file gambar di `storage/app/public/articles` akan terhapus secara fisik
- Juga otomatis menghapus file lama saat update gambar

---

## File dan Perubahan yang Dibuat

### Models

- **`app/Models/Tag.php`** - Model baru untuk tags/labels berita
- **`app/Models/Article.php`** - Update:
    - Tambah import `Tag`
    - Tambah `featured_image` ke fillable
    - Tambah relasi `tags()` (belongsToMany)

### Migrations

- **`database/migrations/2026_05_30_000004_add_featured_image_to_articles_table.php`** - Tambah kolom featured_image
- **`database/migrations/2026_05_30_000005_create_tags_table.php`** - Buat tabel tags dan pivot table article_tag

### Controllers

- **`app/Http/Controllers/ArticleController.php`** (BARU) - Public controller untuk menampilkan detail artikel
- **`app/Http/Controllers/Admin/ArticleController.php`** - Update:
    - Tambah import `Tag` dan `Storage`
    - Update `create()` - tambah tags
    - Update `store()` - handle featured_image upload dan tags
    - Update `edit()` - tambah tags
    - Update `update()` - handle featured_image update dan tags sync
    - Update `destroy()` - hapus featured_image dari storage

### Views

- **`resources/views/articles/show.blade.php`** (BARU) - Halaman detail artikel publik dengan:
    - Featured image responsif
    - Kategori dan tags
    - Konten artikel lengkap
    - Profil penulis dengan detail lengkap
- **`resources/views/admin/articles/create.blade.php`** - Update form:
    - Tambah field tags (multiple select)
    - Tambah field featured_image upload
- **`resources/views/admin/articles/edit.blade.php`** - Update form:
    - Tampilkan preview gambar lama
    - Tambah field tags (multiple select)
    - Tambah field featured_image upload

### Routes

- **`routes/web.php`** - Tambah route publik:
    ```php
    Route::get('/berita/{slug}', [App\Http\Controllers\ArticleController::class, 'show'])->name('articles.show');
    ```

---

## Cara Menggunakan

### 1. Setup Database

Pastikan MySQL server berjalan di Laragon, kemudian jalankan migrations:

```bash
php artisan migrate
```

Ini akan membuat:

- Kolom `featured_image` di tabel `articles`
- Tabel `tags`
- Tabel pivot `article_tag`

### 2. Membuat Tags (Opsional - Setup Awal)

Buat beberapa tags di database:

```bash
php artisan tinker
```

Kemudian di Tinker shell:

```php
App\Models\Tag::create(['name' => 'Berita', 'slug' => 'berita']);
App\Models\Tag::create(['name' => 'Teknologi', 'slug' => 'teknologi']);
App\Models\Tag::create(['name' => 'Pendidikan', 'slug' => 'pendidikan']);
```

### 3. Membuat Artikel Baru

- Login ke admin panel
- Navigasi ke "Daftar Berita" → "Tambah Artikel"
- Isi form dengan:
    - Judul
    - Kategori
    - Tags (multiple select dengan CTRL)
    - Ringkasan
    - Gambar Sampul (upload)
    - Isi Berita
    - Tanggal Publikasi
- Klik "Simpan"

### 4. Melihat Detail Artikel

- Artikel akan otomatis tersimpan dengan slug
- Akses di URL: `http://localhost/berita/judul-artikel-[timestamp]`
- Halaman akan menampilkan:
    - Gambar sampul besar responsif
    - Kategori dan tags
    - Konten artikel lengkap
    - Info profil penulis dengan telepon dan biografi

### 5. Update/Edit Artikel

- Admin dapat mengupdate artikel
- Jika mengubah gambar, gambar lama akan otomatis terhapus dari storage

### 6. Hapus Artikel

- Admin dapat menghapus artikel
- Gambar sampul akan otomatis terhapus dari folder `storage/app/public/articles`
- Tidak akan membebani ruang penyimpanan server

---

## Fitur Keamanan

### File Upload Security

✅ Validasi format file: hanya JPEG, PNG, JPG, GIF
✅ Validasi ukuran: maksimal 2MB
✅ File disimpan di folder terstruktur: `storage/app/public/articles`

### Physical File Deletion

✅ Gambar terhapus fisik saat artikel dihapus
✅ Gambar lama terhapus saat update dengan gambar baru
✅ Mencegah orphaned files di storage

### Access Control

✅ Route detail artikel publik (tidak perlu login)
✅ Route admin protected dengan auth middleware
✅ Admin hanya bisa manage artikel sendiri atau semua (sesuai setup auth)

---

## Struktur Folder Storage

```
storage/app/public/articles/
├── nama-file-gambar-1.jpg
├── nama-file-gambar-2.png
└── ...
```

File akan otomatis dihapus saat artikel dihapus.

---

## Catatan Penting

1. **Symbolic Link**: Pastikan symbolic link sudah dibuat:

    ```bash
    php artisan storage:link
    ```

    Ini membuat akses dari `public/storage` → `storage/app/public`

2. **Permissions**: Pastikan folder `storage/app/public` memiliki permission write:

    ```bash
    chmod -R 775 storage/app/public
    ```

3. **Database**: Migrations harus dijalankan sebelum menggunakan fitur ini

4. **Tags**: Sebelum membuat artikel, pastikan ada beberapa tags yang tersedia

---

## Testing Checklist

- [ ] Migrations berhasil dijalankan
- [ ] Admin bisa membuat artikel dengan gambar
- [ ] Admin bisa membuat artikel dengan tags
- [ ] Gambar tersimpan di `storage/app/public/articles/`
- [ ] Artikel bisa diakses di `/berita/{slug}`
- [ ] Halaman detail menampilkan gambar, kategori, tags, dan profil penulis
- [ ] Admin bisa update artikel dan gambar lama otomatis terhapus
- [ ] Admin bisa delete artikel dan gambar otomatis terhapus dari storage
- [ ] Profil penulis menampilkan telepon dan biografi dengan lengkap
