<?php
// BAGIAN 1: Include file konfigurasi database
require_once 'config.php';

// BAGIAN 2: Query untuk mengambil semua data buku dari database
// ORDER BY id DESC = urutkan dari yang terbaru
$query = "SELECT * FROM buku ORDER BY id DESC";
$result = mysqli_query($conn, $query);

// BAGIAN 3: Tampilkan notifikasi sesuai parameter URL
$message = '';
if (isset($_GET['message'])) {
    switch ($_GET['message']) {
        case 'success_add':
            $message = '<div class="alert success">✅ Data buku berhasil ditambahkan!</div>';
            break;
        case 'success_update':
            $message = '<div class="alert success">✅ Data buku berhasil diupdate!</div>';
            break;
        case 'success_delete':
            $message = '<div class="alert success">✅ Data buku berhasil dihapus!</div>';
            break;
        case 'error':
            $message = '<div class="alert error">❌ Terjadi kesalahan!</div>';
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Buku - Rafid Juniantara</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <!-- HEADER -->
        <header>
            <h1>📚 Sistem Manajemen Buku Perpustakaan</h1>
            <p>Aplikasi CRUD - Rafid Juniantara (1202305028)</p>
        </header>

        <!-- NOTIFIKASI -->
        <?php echo $message; ?>

        <!-- TOMBOL TAMBAH -->
        <div class="action-bar">
            <a href="create.php" class="btn btn-primary">+ Tambah Buku Baru</a>
        </div>

        <!-- TABEL DATA BUKU -->
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul Buku</th>
                        <th>Pengarang</th>
                        <th>Penerbit</th>
                        <th>Tahun Terbit</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // BAGIAN 4: Cek apakah ada data
                    if (mysqli_num_rows($result) > 0) {
                        $no = 1;
                        // Loop untuk menampilkan setiap data buku
                        while ($row = mysqli_fetch_assoc($result)) {
                    ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo htmlspecialchars($row['judul']); ?></td>
                            <td><?php echo htmlspecialchars($row['pengarang']); ?></td>
                            <td><?php echo htmlspecialchars($row['penerbit']); ?></td>
                            <td><?php echo $row['tahun_terbit']; ?></td>
                            <td><?php echo $row['stok']; ?></td>
                            <td class="action-buttons">
                                <!-- Tombol Edit: kirim ID buku ke update.php -->
                                <a href="update.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-edit">✏️ Edit</a>
                                <!-- Tombol Hapus: kirim ID buku ke delete.php -->
                                <a href="delete.php?id=<?php echo $row['id']; ?>" 
                                   class="btn btn-delete" 
                                   onclick="return confirm('Yakin ingin menghapus buku <?php echo htmlspecialchars($row['judul']); ?>?')">🗑️ Hapus</a>
                            </td>
                        </tr>
                    <?php 
                        }
                    } else {
                        // Jika tidak ada data
                    ?>
                        <tr>
                            <td colspan="7" class="no-data">📭 Tidak ada data buku</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <!-- FOOTER -->
        <footer>
            <p>UTS Pemrograman Web - Rafid Juniantara (1202305028)</p>
            <p>Sistem CRUD dengan PHP & MySQL</p>
        </footer>
    </div>
</body>
</html>
<?php 
// BAGIAN 5: Tutup koneksi database
mysqli_close($conn); 
?>