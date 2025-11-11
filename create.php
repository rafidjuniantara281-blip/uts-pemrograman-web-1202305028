<?php
// BAGIAN 1: Include file konfigurasi
require_once 'config.php';

// Array untuk menyimpan error validasi
$errors = [];

// BAGIAN 2: Proses form ketika tombol Submit diklik
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // BAGIAN 3: Ambil data dari form dan hapus spasi di awal/akhir
    $judul = trim($_POST['judul']);
    $pengarang = trim($_POST['pengarang']);
    $penerbit = trim($_POST['penerbit']);
    $tahun_terbit = trim($_POST['tahun_terbit']);
    $stok = trim($_POST['stok']);

    // BAGIAN 4: Validasi setiap input
    if (empty($judul)) {
        $errors[] = "⚠️ Judul buku harus diisi";
    }
    if (empty($pengarang)) {
        $errors[] = "⚠️ Pengarang harus diisi";
    }
    if (empty($penerbit)) {
        $errors[] = "⚠️ Penerbit harus diisi";
    }
    if (empty($tahun_terbit) || !is_numeric($tahun_terbit)) {
        $errors[] = "⚠️ Tahun terbit harus berupa angka";
    }
    if (empty($stok) || !is_numeric($stok) || $stok < 0) {
        $errors[] = "⚠️ Stok harus berupa angka positif";
    }

    // BAGIAN 5: Jika tidak ada error, simpan ke database
    if (empty($errors)) {
        // Escape string untuk keamanan (mencegah SQL Injection)
        $judul = mysqli_real_escape_string($conn, $judul);
        $pengarang = mysqli_real_escape_string($conn, $pengarang);
        $penerbit = mysqli_real_escape_string($conn, $penerbit);
        $tahun_terbit = (int)$tahun_terbit;
        $stok = (int)$stok;

        // Query INSERT untuk menambah data ke tabel buku
        $query = "INSERT INTO buku (judul, pengarang, penerbit, tahun_terbit, stok) 
                  VALUES ('$judul', '$pengarang', '$penerbit', $tahun_terbit, $stok)";

        // Eksekusi query
        if (mysqli_query($conn, $query)) {
            // Jika berhasil, redirect ke index.php dengan pesan sukses
            header("Location: index.php?message=success_add");
            exit();
        } else {
            // Jika gagal, tampilkan error
            $errors[] = "❌ Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Buku Baru - Rafid Juniantara</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <header>
            <h1>📖 Tambah Buku Baru</h1>
            <p>Rafid Juniantara (1202305028)</p>
        </header>

        <!-- BAGIAN 6: Tampilkan error jika ada -->
        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- BAGIAN 7: Form Input Data -->
        <div class="form-container">
            <form method="POST" action="">
                
                <!-- Input Judul Buku -->
                <div class="form-group">
                    <label for="judul">Judul Buku <span class="required">*</span></label>
                    <input type="text" 
                           id="judul" 
                           name="judul" 
                           value="<?php echo isset($_POST['judul']) ? htmlspecialchars($_POST['judul']) : ''; ?>" 
                           placeholder="Contoh: Laskar Pelangi"
                           required>
                </div>

                <!-- Input Pengarang -->
                <div class="form-group">
                    <label for="pengarang">Pengarang <span class="required">*</span></label>
                    <input type="text" 
                           id="pengarang" 
                           name="pengarang" 
                           value="<?php echo isset($_POST['pengarang']) ? htmlspecialchars($_POST['pengarang']) : ''; ?>" 
                           placeholder="Contoh: Andrea Hirata"
                           required>
                </div>

                <!-- Input Penerbit -->
                <div class="form-group">
                    <label for="penerbit">Penerbit <span class="required">*</span></label>
                    <input type="text" 
                           id="penerbit" 
                           name="penerbit" 
                           value="<?php echo isset($_POST['penerbit']) ? htmlspecialchars($_POST['penerbit']) : ''; ?>" 
                           placeholder="Contoh: Bentang Pustaka"
                           required>
                </div>

                <!-- Input Tahun Terbit -->
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                    <input type="number" 
                           id="tahun_terbit" 
                           name="tahun_terbit" 
                           value="<?php echo isset($_POST['tahun_terbit']) ? htmlspecialchars($_POST['tahun_terbit']) : date('Y'); ?>" 
                           min="1900" 
                           max="<?php echo date('Y'); ?>" 
                           placeholder="Contoh: 2020"
                           required>
                </div>

                <!-- Input Stok -->
                <div class="form-group">
                    <label for="stok">Stok <span class="required">*</span></label>
                    <input type="number" 
                           id="stok" 
                           name="stok" 
                           value="<?php echo isset($_POST['stok']) ? htmlspecialchars($_POST['stok']) : '0'; ?>" 
                           min="0" 
                           placeholder="Contoh: 10"
                           required>
                </div>

                <!-- Tombol Submit dan Batal -->
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Simpan</button>
                    <a href="index.php" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php 
// BAGIAN 8: Tutup koneksi database
mysqli_close($conn); 
?>