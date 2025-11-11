<?php
// BAGIAN 1: Include file konfigurasi
require_once 'config.php';

// BAGIAN 2: Ambil ID dari URL
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// BAGIAN 3: Cek apakah ID valid
if ($id <= 0) {
    // Jika ID tidak valid, redirect dengan pesan error
    header("Location: index.php?message=error");
    exit();
}

// BAGIAN 4: Cek apakah data dengan ID tersebut ada di database
$check_query = "SELECT id FROM buku WHERE id = $id";
$check_result = mysqli_query($conn, $check_query);

// Jika data tidak ditemukan
if (mysqli_num_rows($check_result) == 0) {
    header("Location: index.php?message=error");
    exit();
}

// BAGIAN 5: Hapus data dari database
// Query DELETE untuk menghapus buku berdasarkan ID
$delete_query = "DELETE FROM buku WHERE id = $id";

// Eksekusi query
if (mysqli_query($conn, $delete_query)) {
    // Jika berhasil dihapus, redirect dengan pesan sukses
    header("Location: index.php?message=success_delete");
} else {
    // Jika gagal, redirect dengan pesan error
    header("Location: index.php?message=error");
}

// BAGIAN 6: Tutup koneksi database
mysqli_close($conn);

// Keluar dari script
exit();
?>

