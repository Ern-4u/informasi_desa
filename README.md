# 🏡 Sistem Informasi Desa (SID)

![PHP](https://img.shields.io/badge/PHP-8.1%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![CodeIgniter 4](https://img.shields.io/badge/CodeIgniter-4-EF4223?style=flat-square&logo=codeigniter&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![AdminLTE](https://img.shields.io/badge/AdminLTE-3-343A40?style=flat-square)
![MySQL](https://img.shields.io/badge/MySQL-8.0%2B-4479A1?style=flat-square&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

**Sistem Informasi Desa (SID)** adalah aplikasi web berbasis **CodeIgniter 4** yang dirancang sebagai portal informasi resmi desa sekaligus panel manajemen konten (CMS) untuk perangkat desa. Aplikasi ini memudahkan masyarakat mengakses profil desa, berita terbaru, daftar lembaga, hingga lokasi balai desa secara cepat, responsif, dan terstruktur.

---

## ✨ Fitur Utama

### 🌐 Halaman Publik (Front-End)
- **Beranda Interaktif (`/`):**
  - **Topbar & Header Dinamis:** Menampilkan logo desa, judul situs, email, nomor telepon, jam operasional, serta tautan media sosial.
  - **Hero & Peta Lokasi:** Foto utama desa disertai embed **Google Maps** otomatis berdasarkan alamat desa.
  - **Sambutan Kepala Desa:** Menampilkan foto, nama kepala desa, dan kata sambutan resmi.
  - **Profil Desa:** Bagian khusus untuk **Visi & Misi** serta gambar **Struktur Organisasi** desa.
  - **Lembaga Desa:** Menampilkan daftar lembaga desa (hingga 6 lembaga pada beranda) beserta foto dan informasi ketua.
  - **Berita Terbaru:** Menampilkan 3 berita terbaru di beranda dengan tautan ke arsip berita lengkap.
  - **F.A.Q & Kontak:** Bagian pertanyaan umum dan informasi kontak resmi desa.
- **Portal Berita (`/berita` & `/berita/{id}`):**
  - Daftar berita lengkap dengan **pagination** (6 berita per halaman).
  - Halaman detail berita untuk membaca artikel secara penuh.

### 🔐 Panel Admin (Back-End)
Dilengkapi autentikasi berbasis session (`FilterAdmin`) dan antarmuka **AdminLTE** dengan editor teks kaya (**Summernote**):
- **Dashboard (`Admin/Dashboard`):** Halaman ringkasan panel administrasi.
- **Profil Desa:**
  - **Visi & Misi (`Admin/Profile/visimisi`):** Pengelolaan teks visi dan misi menggunakan Summernote.
  - **Struktur Organisasi (`Admin/Profile/organisasi`):** Unggah dan perbarui bagan struktur organisasi desa.
  - **Sambutan Kepala Desa (`Admin/Setting/sambutan`):** Kelola nama, foto, dan teks sambutan kepala desa.
- **Manajemen Lembaga (`Admin/Lembaga`):** CRUD lengkap (Tambah, Detail, Edit, Hapus) data lembaga desa, ketua, periode jabatan, dan upload foto (maks. 5 MB).
- **Manajemen Berita (`Admin/Berita`):** CRUD lengkap (Tambah, Detail, Edit, Hapus) berita dengan tanggal postingan, validasi input, dan upload foto (maks. 5 MB).
- **Manajemen Pengguna (`Admin/User`):** CRUD akun pengguna, pengaturan level akses (`Admin` / `User`), serta fitur ubah password.
- **Pengaturan Situs:**
  - **Header (`Admin/Setting/header`):** Ubah teks header dan logo desa.
  - **Detail Desa (`Admin/Setting/detail_desa`):** Kelola nama desa, alamat, nomor telepon, email, jam operasional, tautan media sosial, dan foto desa.

---

## 🛠️ Teknologi yang Digunakan

| Komponen | Teknologi |
| :--- | :--- |
| **Backend Framework** | CodeIgniter 4 (`codeigniter4/framework`) |
| **Bahasa Pemrograman** | PHP `^8.1` |
| **Database** | MySQL / MariaDB (`MySQLi`) |
| **Front-End UI** | Template **CoreBiz** (Bootstrap 5.3, Bootstrap Icons, AOS, GLightbox, Swiper) |
| **Back-End UI** | **AdminLTE** (Bootstrap 4, Font Awesome, Summernote) |

---

## 🗄️ Struktur Database

Database utama menggunakan `db_sid_desa` (file dump: [`db_sid_desa.sql`](db_sid_desa.sql)) yang terdiri dari 4 tabel:

| Tabel | Keterangan |
| :--- | :--- |
| `tbl_desa` | Menyimpan pengaturan utama, profil desa, sambutan, visi/misi, kontak, logo, dan gambar struktur organisasi. |
| `tbl_berita` | Menyimpan data berita (`judul_berita`, `deskripsi`, `foto`, `tgl_postingan`, timestamps). |
| `tbl_lembaga` | Menyimpan data lembaga desa (`nama_lembaga`, `deskripsi_lembaga`, `nama_ketua`, `periode_ketua`, `foto_lembaga`). |
| `tbl_user` | Menyimpan data akun login admin/user beserta level akses. |

---

## 📁 Struktur Direktori Penting

```text
informasi_desa/
├── app/
│   ├── Config/             # Konfigurasi Routes, Filters, Database, dll.
│   ├── Controllers/
│   │   ├── Admin/          # Controller panel admin (Berita, Lembaga, Profile, Setting, User, Dashboard)
│   │   ├── Front/          # Controller halaman publik (Berita)
│   │   ├── Auth.php        # Autentikasi login & logout
│   │   └── Home.php        # Halaman beranda publik
│   ├── Filters/            # FilterAdmin untuk proteksi rute admin
│   ├── Models/             # ModelBerita, ModelLembaga, ModelSetting, ModelUser, ModelAuth
│   └── Views/              # Template front-end (index.php, front/) & back-end (v_back_end.php, Admin/)
├── public/
│   ├── AdminLTE/           # Aset tema panel admin
│   ├── template/           # Aset tema halaman publik (CoreBiz)
│   └── foto/               # Direktori upload gambar (berita, desa, kades, lembaga, logo, struktur_organisasi)
├── writable/               # Cache, logs, session, dan temporary files
├── db_sid_desa.sql         # File SQL utama untuk impor database
└── .env                    # Konfigurasi environment aplikasi
```

---

## 🚀 Panduan Instalasi & Menjalankan Proyek

### 1. Prasyarat Server
- **PHP 8.1** atau lebih baru
- Ekstensi PHP: `intl`, `mbstring`, `mysqli`, `json`, `curl` (opsional)
- **Composer**
- **MySQL / MariaDB** (Laragon, XAMPP, atau server lokal lainnya)

### 2. Langkah Instalasi

1. **Clone repository**
   ```bash
   git clone <repo-url>
   cd informasi_desa
   ```

2. **Install dependensi Composer**
   ```bash
   composer install
   ```

3. **Konfigurasi Environment (`.env`)**
   Pastikan file `.env` sudah ada (atau salin dari `env` jika belum tersedia), lalu sesuaikan konfigurasi URL dan database:
   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost:8080'

   database.default.hostname = localhost
   database.default.database = db_sid_desa
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.port = 3306
   ```

4. **Impor Database**
   - Buat database baru bernama `db_sid_desa` di phpMyAdmin atau MySQL CLI.
   - Impor file [`db_sid_desa.sql`](db_sid_desa.sql) ke dalam database tersebut.

5. **Pastikan Hak Akses Folder**
   Pastikan direktori berikut dapat ditulisi (*writable*) oleh web server:
   - `writable/`
   - `public/foto/` (beserta subfolder `berita/`, `desa/`, `kades/`, `lembaga/`, `logo/`, `struktur_organisasi/`)

6. **Jalankan Aplikasi**
   - **Menggunakan Spark (Development Server):**
     ```bash
     php spark serve
     ```
     Lalu buka `http://localhost:8080` di browser.
   - **Menggunakan Laragon / Apache / Nginx:**
     Arahkan *Document Root* virtual host ke folder `public/`.

---

## 🔑 Akun Login Default

Akses halaman login melalui `/Auth/login` dengan kredensial bawaan dari [`db_sid_desa.sql`](db_sid_desa.sql):

| Peran | Username | Password | Level |
| :--- | :--- | :--- | :---: |
| **Admin** | `Admin` | `12345` | `1` |
| **User** | `User` | `12345` | `2` |

> **Peringatan Keamanan:** Segera ubah password akun bawaan melalui menu **User** di panel admin sebelum aplikasi digunakan di lingkungan produksi.

---

## 🧭 Daftar Rute Utama

| URL | Controller | Keterangan |
| :--- | :--- | :--- |
| `/` | `Home::index` | Beranda publik sistem informasi desa |
| `/berita` | `Front\Berita::index` | Daftar berita publik dengan pagination |
| `/berita/{id}` | `Front\Berita::detail` | Detail artikel berita |
| `/Auth/login` | `Auth::login` | Halaman login panel admin |
| `/Admin/Dashboard` | `Admin\Dashboard::index` | Dashboard admin (memerlukan login) |

---

## 📚 Dokumentasi Tambahan

- [`CRUD_LEMBAGA.md`](CRUD_LEMBAGA.md) — Dokumentasi detail implementasi CRUD Lembaga Desa.
- [`CRUD_SLIDER.md`](CRUD_SLIDER.md) — Dokumentasi referensi CRUD Slider.

---

## 📄 Lisensi

Proyek ini menggunakan lisensi **MIT**. Silakan lihat file [`LICENSE`](LICENSE) untuk informasi selengkapnya.
