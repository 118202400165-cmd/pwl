<?php
// tambah.php
include 'koneksi.php';
$error_msg = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];

    // Inovasi Keamanan: Menggunakan Prepared Statement untuk INSERT
    $stmt = $koneksi->prepare("INSERT INTO mahasiswa (nama, nim, jurusan) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $nim, $jurusan);

    if ($stmt->execute()) {
        $stmt->close();
        $koneksi->close();
        header("Location: index.php?status=sukses");
        exit();
    } else {
        $error_msg = "Error: Gagal menyimpan data. " . $stmt->error;
        $stmt->close();
    }
}
$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-dark">
    <div class="container my-5">
        <div class="card p-5 shadow-lg mx-auto" style="max-width: 600px;">
            <h2 class="card-title text-center mb-4 text-primary">📥 Formulir Tambah Data</h2>
            
            <?php if ($error_msg): ?>
                <div class="alert alert-danger"><?= $error_msg ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap:</label>
                    <input type="text" class="form-control" id="nama" name="nama" required placeholder="Contoh: Andi Wijaya">
                </div>
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM:</label>
                    <input type="text" class="form-control" id="nim" name="nim" required placeholder="Contoh: 200101001">
                </div>
                <div class="mb-4">
                    <label for="jurusan" class="form-label">Jurusan:</label>
                    <select class="form-select" id="jurusan" name="jurusan" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="Teknik Informatika">Teknik Informatika</option>
                        <option value="Sistem Informasi">Sistem Informasi</option>
                        <option value="Akuntansi">Akuntansi</option>
                        <option value="Manajemen">Manajemen</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Simpan Data Baru</button>
                <a href="index.php" class="btn btn-secondary w-100 mt-2">Kembali</a>
            </form>
        </div>
    </div>
</body>
</html>