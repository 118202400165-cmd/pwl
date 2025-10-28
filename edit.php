<?php
// edit.php
include 'koneksi.php';

$id = $_GET['id'] ?? 0;
$data = null;
$error_msg = '';

// Ambil data lama menggunakan Prepared Statement
$stmt_select = $koneksi->prepare("SELECT id, nama, nim, jurusan FROM mahasiswa WHERE id = ?");
$stmt_select->bind_param("i", $id);
$stmt_select->execute();
$result = $stmt_select->get_result();

if ($result->num_rows > 0) {
    $data = $result->fetch_assoc();
} else {
    // Jika data tidak ditemukan, redirect
    $stmt_select->close();
    $koneksi->close();
    header("Location: index.php?status=gagal");
    exit();
}
$stmt_select->close();

// Proses Update Data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $nim = $_POST['nim'];
    $jurusan = $_POST['jurusan'];

    // Inovasi Keamanan: Menggunakan Prepared Statement untuk UPDATE
    $stmt_update = $koneksi->prepare("UPDATE mahasiswa SET nama=?, nim=?, jurusan=? WHERE id=?");
    $stmt_update->bind_param("sssi", $nama, $nim, $jurusan, $id);

    if ($stmt_update->execute()) {
        $stmt_update->close();
        $koneksi->close();
        header("Location: index.php?status=sukses");
        exit();
    } else {
        $error_msg = "Error: Gagal memperbarui data. " . $stmt_update->error;
        $stmt_update->close();
    }
}
$koneksi->close();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-info">
    <div class="container my-5">
        <div class="card p-5 shadow-lg mx-auto" style="max-width: 600px;">
            <h2 class="card-title text-center mb-4 text-warning">✏️ Formulir Edit Data (ID: <?= $data['id'] ?>)</h2>
            
            <?php if ($error_msg): ?>
                <div class="alert alert-danger"><?= $error_msg ?></div>
            <?php endif; ?>

            <form action="" method="post">
                <div class="mb-3">
                    <label for="nama" class="form-label">Nama Lengkap:</label>
                    <input type="text" class="form-control" id="nama" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
                </div>
                <div class="mb-3">
                    <label for="nim" class="form-label">NIM:</label>
                    <input type="text" class="form-control" id="nim" name="nim" value="<?= htmlspecialchars($data['nim']) ?>" required>
                </div>
                <div class="mb-4">
                    <label for="jurusan" class="form-label">Jurusan:</label>
                    <select class="form-select" id="jurusan" name="jurusan" required>
                        <?php
                        $options = ['Teknik Informatika', 'Sistem Informasi', 'Akuntansi', 'Manajemen'];
                        foreach ($options as $opt) {
                            $selected = ($opt == $data['jurusan']) ? 'selected' : '';
                            echo "<option value=\"$opt\" $selected>$opt</option>";
                        }
                        ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-warning w-100">Perbarui Data</button>
                <a href="index.php" class="btn btn-secondary w-100 mt-2">Batal</a>
            </form>
        </div>
    </div>
</body>
</html>