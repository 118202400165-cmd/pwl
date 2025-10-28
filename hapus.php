<?php
// hapus.php
include 'koneksi.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    // Inovasi Keamanan: Menggunakan Prepared Statement untuk DELETE
    $stmt = $koneksi->prepare("DELETE FROM mahasiswa WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        $stmt->close();
        $koneksi->close();
        header("Location: index.php?status=sukses");
        exit();
    } else {
        $stmt->close();
        $koneksi->close();
        header("Location: index.php?status=gagal");
        exit();
    }
}

// Jika ID tidak valid
$koneksi->close();
header("Location: index.php?status=gagal");
exit();
?>