<?php
// BAGIAN 1: Include file konfigurasi
require_once 'config.php';

$errors = [];

// BAGIAN 2: Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// BAGIAN 3: Cek apakah ID valid
if ($id <= 0) {
    header("Location: index.php?message=error");
    exit();
}

// BAGIAN 4: Ambil data buku berdasarkan ID
$query = "SELECT * FROM buku WHERE id = $id";
$result = mysqli_query($conn, $query);

// Jika data tidak ditemukan, redirect ke index
if (mysqli_num_rows($result) == 0) {
    header("Location: index.php?message=error");
    exit();
}

// Simpan data buku ke variabel
$buku = mysqli_fetch_assoc($result);

// BAGIAN 5: Proses form ketika tombol Update diklik
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    
    // Ambil data dari form
    $judul = trim($_POST['judul']);
    $pengarang = trim($_POST['pengarang']);
    $penerbit = trim($_POST['penerbit']);
    $tahun_terbit = trim($_POST['tahun_terbit']);
    $stok = trim($_POST['stok']);

    // Validasi input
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

    // BAGIAN 6: Jika tidak ada error, update database
    if (empty($errors)) {
        // Escape string untuk keamanan
        $judul = mysqli_real_escape_string($conn, $judul);
        $pengarang = mysqli_real_escape_string($conn, $pengarang);
        $penerbit = mysqli_real_escape_string($conn, $penerbit);
        $tahun_terbit = (int)$tahun_terbit;
        $stok = (int)$stok;

        // Query UPDATE untuk mengubah data
        $query = "UPDATE buku SET 
                  judul = '$judul',
                  pengarang = '$pengarang',
                  penerbit = '$penerbit',
                  tahun_terbit = $tahun_terbit,
                  stok = $stok
                  WHERE id = $id";

        // Eksekusi query
        if (mysqli_query($conn, $query)) {
            // Jika berhasil, redirect ke index dengan pesan sukses
            header("Location: index.php?message=success_update");
            exit();
        } else {
            $errors[] = "❌ Error: " . mysqli_error($conn);
        }
    }
} else {
    // BAGIAN 7: Isi form dengan data yang ada (untuk ditampilkan)
    $_POST = $buku;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku - Rafid Juniantara</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <header>
            <h1>✏️ Edit Data Buku</h1>
            <p>Rafid Juniantara (1202305028)</p>
        </header>

        <!-- Tampilkan error jika ada -->
        <?php if (!empty($errors)): ?>
            <div class="alert error">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- BAGIAN 8: Form Edit Data (sudah terisi dengan data lama) -->
        <div class="form-container">
            <form method="POST" action="">
                
                <div class="form-group">
                    <label for="judul">Judul Buku <span class="required">*</span></label>
                    <input type="text" 
                           id="judul" 
                           name="judul" 
                           value="<?php echo htmlspecialchars($_POST['judul']); ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="pengarang">Pengarang <span class="required">*</span></label>
                    <input type="text" 
                           id="pengarang" 
                           name="pengarang" 
                           value="<?php echo htmlspecialchars($_POST['pengarang']); ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="penerbit">Penerbit <span class="required">*</span></label>
                    <input type="text" 
                           id="penerbit" 
                           name="penerbit" 
                           value="<?php echo htmlspecialchars($_POST['penerbit']); ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit <span class="required">*</span></label>
                    <input type="number" 
                           id="tahun_terbit" 
                           name="tahun_terbit" 
                           value="<?php echo htmlspecialchars($_POST['tahun_terbit']); ?>" 
                           min="1900" 
                           max="<?php echo date('Y'); ?>" 
                           required>
                </div>

                <div class="form-group">
                    <label for="stok">Stok <span class="required">*</span></label>
                    <input type="number" 
                           id="stok" 
                           name="stok" 
                           value="<?php echo htmlspecialchars($_POST['stok']); ?>" 
                           min="0" 
                           required>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">💾 Update</button>
                    <a href="index.php" class="btn btn-secondary">❌ Batal</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
<?php 
// BAGIAN 9: Tutup koneksi database
mysqli_close($conn); 
?>