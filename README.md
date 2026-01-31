# Informasi Desa (Sistem Informasi Desa)

**Deskripsi singkat**

Sebuah sistem informasi desa sederhana yang dibangun dengan CodeIgniter 4. Mendukung fitur berita, lembaga, profil desa (visi, misi, sambutan), pengaturan situs, dan manajemen pengguna melalui panel admin.

---

## ⚙️ Fitur utama

- Manajemen Berita (CRUD, upload foto, detail berita)
- Daftar Lembaga Desa (CRUD, foto lembaga)
- Pengaturan Desa (logo, header, kontak, sosial media, sambutan, visi/misi)
- Panel Admin dengan autentikasi (Admin dan User)
- Halaman depan publik yang menampilkan berita, lembaga, peta, dan kontak
- Upload file (foto) tersimpan di `public/foto/`
- Pagination untuk halaman Berita front-end (6 per page)

---

## 🔧 Persyaratan server

- PHP 8.1 atau lebih baru
- Ekstensi: `intl`, `mbstring`, `json`, `curl` (opsional), `mysqlnd` (jika pakai MySQL)
- Webserver di-set ke folder `public/` (Laragon, XAMPP, Nginx, Apache)

---

## 🚀 Setup / Install (Singkat)

1. Clone repository:

   git clone <repo-url>

2. Install dependensi jika diperlukan (project ini memakai composer framework):

   composer install

3. Copy environment file dan sesuaikan:

   cp env .env
   - Sesuaikan konfigurasi database pada `.env` (db.default.\*)

4. Impor database (pakai phpMyAdmin atau CLI):
   - File SQL yang tersedia:
     - `db_web_kampus_ci4.sql`
     - `database/db_web_kampus_ci4 (2).sql`

   Jika tabel `tbl_desa` belum memiliki kolom `header`, jalankan:

   ```sql
   ALTER TABLE tbl_desa ADD COLUMN header TEXT NULL;
   ```

5. Pastikan folder writable:
   - `writable/` dan `public/uploads` (atau `public/foto/`) memiliki permission write.

6. Jalankan aplikasi (Laragon):
   - Akses melalui virtual host yang mengarah ke folder `public`
   - Atau jalankan server built-in (dev):

     php spark serve

---

## 🔐 Kredensial default

- Admin
  - Username: `Admin`
  - Password: `12345`

- User
  - Username: `User`
  - Password: `12345`

(Catatan: Ubah password setelah setup untuk produksi.)

---

## 🗂 Struktur penting

- `app/Controllers` - Controller aplikasi
- `app/Models` - Model (akses DB)
- `app/Views` - View / template
- `public/` - file publik, asset, uploads
- `database/` & root SQL - file dump untuk impor DB

---

## 📝 Catatan pengembang & perubahan penting

- `ModelSetting::$allowedFields` sudah ditambahkan `header` agar field header dapat diupdate melalui form.
- View `v_back_end.php` diubah untuk menggunakan variabel `$setting` yang diteruskan controller, bukan `$this->ModelSetting`.
- Front Berita sekarang menggunakan pagination (6 item per halaman) di `App\Controllers\Front\Berita`.

---

## 💬 Kontribusi & Laporan bug

Saran, perbaikan, atau laporan bug silakan buat issue atau kirim PR. Sertakan langkah untuk mereproduksi bug dan versi PHP yang dipakai.

---

## 📄 Lisensi

Project ini mengikuti lisensi yang ada pada repository (lihat file `LICENSE`).

---

Jika Anda ingin, saya bisa menambahkan panduan migrasi, skrip seed, atau instruksi deploy lebih spesifik untuk Laragon/Apache/Nginx. 😊
