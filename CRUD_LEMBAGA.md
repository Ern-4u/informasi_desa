# CRUD Lembaga dengan Upload Foto - Dokumentasi

## Fitur yang Tersedia

### 1. **READ (Lihat Data)**

- **URL**: `/admin/lembaga`
- **Fungsi**: Menampilkan daftar semua lembaga dengan foto
- **Fitur**:
  - Tampilkan foto, nama lembaga, nama ketua, dan periode ketua
  - Tombol Edit dan Delete untuk setiap data
  - Tampilan thumbnail foto dengan ukuran maksimal 70x70px

### 2. **CREATE (Tambah Data)**

- **URL**: `/admin/lembaga/input`
- **Fungsi**: Form untuk menambah lembaga baru dengan upload foto
- **Field yang diisi**:
  - Nama Lembaga (required, unique, min 3 karakter)
  - Deskripsi Lembaga (required)
  - Nama Ketua (required)
  - Periode Ketua (required)
  - Foto Lembaga (required, JPG/PNG/GIF, max 5MB)
- **Preview**: Menampilkan preview foto sebelum submit
- **Proses Upload**:
  1. Validasi input di database
  2. Insert data ke database dulu (untuk mendapatkan ID)
  3. Generate nama file: `{id_lembaga}_{timestamp}_{random_name}`
  4. Move file ke `public/foto/lembaga/`
  5. Update database dengan nama file foto

### 3. **UPDATE (Edit Data)**

- **URL**: `/admin/lembaga/edit/{id_lembaga}`
- **Fungsi**: Form untuk mengedit lembaga yang sudah ada
- **Fitur**:
  - Tampilkan data lama
  - Opsi untuk mengubah foto (opsional)
  - Preview foto lama saat ini
  - Preview foto baru sebelum update
  - Otomatis hapus foto lama jika upload foto baru
- **Proses Update Foto**:
  1. Update data di database
  2. Jika ada foto baru:
     - Hapus file foto lama dari `public/foto/lembaga/`
     - Generate nama file baru
     - Move file ke `public/foto/lembaga/`
     - Update database dengan nama file baru

### 4. **DELETE (Hapus Data)**

- **URL**: `/admin/lembaga/delete/{id_lembaga}`
- **Fungsi**: Menghapus lembaga dari database
- **Keamanan**:
  - Konfirmasi sebelum delete
  - Otomatis hapus file foto dari server saat delete data

## Struktur Database

```sql
CREATE TABLE `tbl_lembaga` (
  `id_lembaga` int PRIMARY KEY AUTO_INCREMENT,
  `nama_lembaga` varchar(100) NOT NULL UNIQUE,
  `deskripsi_lembaga` text,
  `nama_ketua` varchar(100),
  `periode_ketua` varchar(50),
  `foto_lembaga` varchar(255),
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
```

## Struktur Folder

```
public/
└── foto/
    └── lembaga/          ← Folder untuk menyimpan foto lembaga
        ├── 1_1695824512_abc123.jpg
        ├── 2_1695824513_def456.png
        └── ...
```

## File yang Digunakan

### Controller

- [app/Controllers/Admin/Lembaga.php](app/Controllers/Admin/Lembaga.php)
  - Menangani CREATE, READ, UPDATE, DELETE
  - Upload foto dengan flow: simpan DB dulu, baru move file
  - Hapus file foto otomatis saat delete data

### Model

- [app/Models/ModelLembaga.php](app/Models/ModelLembaga.php)
  - Query database untuk CRUD lembaga

### Views

- [app/Views/Admin/lembaga/v_index.php](app/Views/Admin/lembaga/v_index.php) - Daftar lembaga dengan foto
- [app/Views/Admin/lembaga/v_input.php](app/Views/Admin/lembaga/v_input.php) - Form tambah lembaga
- [app/Views/Admin/lembaga/v_edit.php](app/Views/Admin/lembaga/v_edit.php) - Form edit lembaga

### Migration

- [app/Database/Migrations/2026-01-28-000001_AddFotoLembagaColumn.php](app/Database/Migrations/2026-01-28-000001_AddFotoLembagaColumn.php)
  - Membuat tabel dan menambah field foto_lembaga

## Validasi Foto

- **Format**: JPG, JPEG, PNG, GIF
- **Ukuran Maksimal**: 5MB (5120 KB)
- **Status**: Wajib di upload saat tambah data, opsional saat edit

## Fitur Preview

1. **Preview Foto Saat Input**
   - Menampilkan preview sebelum form di-submit
   - JavaScript function: `previewImage(event)`

2. **Preview Foto Lama Saat Edit**
   - Menampilkan foto yang sedang digunakan
   - Ukuran maksimal: 200x200px

3. **Preview Foto Baru Saat Edit**
   - Menampilkan preview foto baru yang akan di-upload
   - Hanya muncul jika memilih file baru

## Pesan Error Validasi (Bahasa Indonesia)

| Field         | Pesan Error                                                                                                                                                           |
| ------------- | --------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Nama Lembaga  | "Nama Lembaga harus diisi", "Nama Lembaga harus berupa teks", "Nama Lembaga minimal 3 karakter", "Nama Lembaga maksimal 100 karakter", "Nama Lembaga sudah terdaftar" |
| Deskripsi     | "Deskripsi Lembaga harus diisi"                                                                                                                                       |
| Nama Ketua    | "Nama Ketua harus diisi"                                                                                                                                              |
| Periode Ketua | "Periode Ketua harus diisi"                                                                                                                                           |
| Foto          | "Foto Lembaga harus diupload", "Foto harus berformat JPG, JPEG, GIF, atau PNG", "Ukuran foto maksimal 5MB"                                                            |

## Cara Menggunakan

### 1. Jalankan Migration

```bash
php spark migrate
```

### 2. Akses Menu Lembaga

- Buka: `http://localhost/informasi_desa/admin/lembaga`

### 3. Tambah Lembaga Baru

- Klik tombol "Tambah"
- Isi semua field
- Pilih foto (preview akan muncul)
- Klik "Simpan"

### 4. Edit Lembaga

- Klik tombol "Edit" pada data yang ingin diubah
- Ubah data yang diperlukan
- Upload foto baru jika diperlukan (opsional)
- Klik "Update"

### 5. Hapus Lembaga

- Klik tombol "Hapus" pada data
- Konfirmasi penghapusan
- Foto akan otomatis dihapus dari server

## Catatan Penting

1. **Folder Foto**
   - Pastikan folder `public/foto/lembaga/` sudah ada
   - Pastikan folder memiliki permission write (755 atau 777)

2. **Naming Konvensi File Foto**
   - Format: `{id_lembaga}_{timestamp}_{random_name}`
   - Contoh: `1_1695824512_abc123def456.jpg`
   - Ini memastikan tidak ada duplikasi nama file

3. **Database**
   - Field `nama_lembaga` memiliki UNIQUE constraint
   - Tidak bisa ada 2 lembaga dengan nama yang sama

4. **Flashdata Message**
   - Insert: "Lembaga Berhasil Ditambahkan !"
   - Update: "Lembaga Berhasil Diupdate !"
   - Delete: "Lembaga Berhasil Dihapus !"
