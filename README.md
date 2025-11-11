# 📚 Sistem Manajemen Buku Perpustakaan

Aplikasi web CRUD (Create, Read, Update, Delete) sederhana untuk mengelola data buku perpustakaan.

## 🎯 Fitur Aplikasi

- ✅ **Create**: Menambahkan data buku baru
- ✅ **Read**: Menampilkan daftar semua buku
- ✅ **Update**: Mengedit data buku yang sudah ada
- ✅ **Delete**: Menghapus data buku

## 🛠️ Teknologi yang Digunakan

- **Backend**: PHP
- **Frontend**: HTML5 & CSS3
- **Database**: MySQL
- **Version Control**: Git & GitHub

## 📋 Struktur Database

### Tabel: `buku`
| Field | Type | Description |
|-------|------|-------------|
| id | INT (Primary Key, Auto Increment) | ID unik buku |
| judul | VARCHAR(255) | Judul buku |
| pengarang | VARCHAR(100) | Nama pengarang |
| penerbit | VARCHAR(100) | Nama penerbit |
| tahun_terbit | YEAR | Tahun terbit buku |
| stok | INT | Jumlah stok tersedia |
| created_at | TIMESTAMP | Waktu data dibuat |
| updated_at | TIMESTAMP | Waktu data diupdate |

## 🚀 Cara Instalasi

1. **Clone Repository**
   ```bash
   git clone https://github.com/username/uts-pemrograman-web-[NIM].git
   cd uts-pemrograman-web-[NIM]
   ```

2. **Setup Database**
   - Buka phpMyAdmin atau MySQL client
   - Import file `database.sql`
   - Database bernama `perpustakaan` akan otomatis dibuat

3. **Konfigurasi Koneksi Database**
   - Buka file `config.php`
   - Sesuaikan kredensial database:
     ```php
     define('DB_HOST', 'localhost');
     define('DB_USER', 'root');
     define('DB_PASS', '');
     define('DB_NAME', 'perpustakaan');
     ```

4. **Jalankan Aplikasi**
   - Pindahkan folder ke `htdocs` (XAMPP) atau `www` (WAMP)
   - Akses melalui browser: `http://localhost/uts-pemrograman-web-[NIM]`

## 📁 Struktur File

```
uts-pemrograman-web-[NIM]/
│
├── index.php          # Halaman utama (Read)
├── create.php         # Halaman tambah data (Create)
├── update.php         # Halaman edit data (Update)
├── delete.php         # Proses hapus data (Delete)
├── config.php         # Konfigurasi database
├── style.css          # Styling aplikasi
├── database.sql       # File SQL database
└── README.md          # Dokumentasi
```

## 💡 Cara Penggunaan

### Menambah Buku Baru
1. Klik tombol "Tambah Buku Baru"
2. Isi formulir dengan data buku
3. Klik "Simpan"

### Mengedit Buku
1. Klik tombol "Edit" pada buku yang ingin diubah
2. Ubah data yang diperlukan
3. Klik "Update"

### Menghapus Buku
1. Klik tombol "Hapus" pada buku yang ingin dihapus
2. Konfirmasi penghapusan
3. Data akan terhapus dari database

## 🔒 Fitur Keamanan

- ✅ Validasi input form
- ✅ Prepared statements untuk mencegah SQL Injection
- ✅ Escape string pada input user
- ✅ Konfirmasi sebelum menghapus data

## 👨‍💻 Author

- **Nama**: [Nama Lengkap]
- **NIM**: [NIM Anda]
- **Email**: [email@example.com]

## 📝 Lisensi

Project ini dibuat untuk memenuhi tugas UTS Pemrograman Web.

---

**Note**: Pastikan XAMPP/WAMP sudah running sebelum mengakses aplikasi.