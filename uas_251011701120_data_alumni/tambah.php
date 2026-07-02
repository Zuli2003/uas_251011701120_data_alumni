<?php
session_start();
include_once "config/Database.php";
include_once "classes/Alumni.php";

$database = new Database();
$db = $database->getConnection();
$alumni = new Alumni($db);

$error = "";
if($_SERVER["REQUEST_METHOD"] == "POST") {
    $result = $alumni->create($_POST['nim'], $_POST['nama'], $_POST['angkatan'], $_POST['email'], $_POST['status_kerja'], $_POST['tahun_lulus'], $_FILES['foto']);
    if($result === true) {
        header("Location: index.php");
    } else {
        $error = $result;
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Tambah Alumni</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light p-5">
    <div class="container card p-4 shadow" style="max-width: 500px;">
        <h4>Tambah Data Alumni</h4>
        <?php if($error): ?> <div class="alert alert-danger"><?= $error ?></div> <?php endif; ?>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>NIM Alumni</label>
                <input type="text" name="nim" class="form-control" placeholder="Gunakan NIM Asli lu di baris ke-1">
            </div>
            <div class="mb-3">
                <label>Nama Lengkap</label>
                <input type="text" name="nama" class="form-control">
            </div>
            <div class="mb-3">
                <label>Angkatan (Tahun Masuk)</label>
                <input type="number" name="angkatan" class="form-control" placeholder="Contoh: 2022">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="mb-3">
                <label>Status Karir</label>
                <select name="status_kerja" class="form-control">
                    <option value="Bekerja">Bekerja</option>
                    <option value="Kuliah Lanjut">Kuliah Lanjut</option>
                    <option value="Wirausaha">Wirausaha</option>
                </select>
            </div>
            <div class="mb-3">
                <label>Tahun Lulus</label>
                <input type="number" name="tahun_lulus" class="form-control" placeholder="Contoh: 2026">
            </div>
            <div class="mb-3">
                <label>Upload Foto Alumni</label>
                <input type="file" name="foto" class="form-control">
            </div>
            <button type="submit" class="btn btn-primary">Simpan Data</button>
            <a href="index.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>
</html>