<?php
// index.php
include 'koneksi.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard CRUD Inovatif</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
</head>
<body class="bg-light">
    <div class="container my-5">
        <h1 class="text-center mb-5 text-primary">🚀 Inovatif Data Management System</h1>

        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="h4">Tabel Data Mahasiswa</h2>
            <a href="tambah.php" class="btn btn-success shadow-sm">
                <i class="bi bi-plus-circle-fill me-2"></i>Tambah Data Baru
            </a>
        </div>

        <?php
        // Notifikasi Sukses/Gagal (Inovasi: feedback visual yang lebih baik)
        if (isset($_GET['status'])) {
            $status = $_GET['status'];
            $alert_class = ($status == 'sukses') ? 'alert-success' : 'alert-danger';
            $message = ($status == 'sukses') ? 'Operasi database berhasil dilakukan!' : 'Operasi database gagal.';
            echo "<div class='alert $alert_class alert-dismissible fade show' role='alert'>
                    <strong>Info!</strong> $message
                    <button type='button' class='btn-close' data-bs-dismiss='alert' aria-label='Close'></button>
                  </div>";
        }
        ?>

        <div class="card shadow-lg">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">NIM</th>
                                <th scope="col">Nama Mahasiswa</th>
                                <th scope="col">Jurusan</th>
                                <th scope="col" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            // Query SELECT sederhana
                            $sql = "SELECT id, nim, nama, jurusan FROM mahasiswa ORDER BY id DESC";
                            $result = $koneksi->query($sql);

                            if ($result && $result->num_rows > 0) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<th scope='row'>" . $no++ . "</th>";
                                    echo "<td>" . htmlspecialchars($row['nim']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['nama']) . "</td>";
                                    echo "<td>" . htmlspecialchars($row['jurusan']) . "</td>";
                                    echo "<td class='text-center'>
                                        <a href='edit.php?id=" . $row['id'] . "' class='btn btn-sm btn-warning me-2'><i class='bi bi-pencil'></i> Edit</a>
                                        <a href='hapus.php?id=" . $row['id'] . "' class='btn btn-sm btn-danger' onclick=\"return confirm('Apakah Anda yakin ingin menghapus data ini secara permanen?');\"><i class='bi bi-trash'></i> Hapus</a>
                                    </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center p-4 text-muted'>Data masih kosong. Silakan tambah data baru.</td></tr>";
                            }
                            $koneksi->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>