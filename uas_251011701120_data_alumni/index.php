<?php
session_start();
// Dummy session bypass biar lu bisa ngetes CRUD tanpa ribet login dulu saat bikin folder baru
$_SESSION['user_id'] = 1; 
$_SESSION['username'] = "Mugi Zuliansyah";

include_once "config/Database.php";
include_once "classes/Alumni.php";

$database = new Database();
$db = $database->getConnection();
$alumni = new Alumni($db);

$search = isset($_GET['search']) ? $_GET['search'] : "";
$stmt = $alumni->read($search);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Data Alumni</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
    <nav class="navbar navbar-dark bg-dark px-4">
        <span class="navbar-brand mb-0 h1">Sistem Informasi Data Alumni (NIM Akhir: 0)</span>
        <span class="text-white">User: <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
    </nav>

    <div class="container mt-4">
        <div class="card p-4 shadow-sm mb-4 bg-white">
            <h4>Portal Pelacakan Administrasi Alumni</h4>
            <p class="text-muted mb-0">Kelola pelaporan data kelulusan, angkatan, dan status karir alumni secara sistematis.</p>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <a href="tambah.php" class="btn btn-primary">+ Tambah Alumni Baru</a>
        </div>

        <form method="GET" class="row g-2 mb-3">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari NIM atau Nama Alumni..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <div class="col-auto">
                <button type="submit" class="btn btn-secondary">Cari</button>
            </div>
        </form>

        <table class="table table-bordered table-hover bg-white shadow-sm">
            <thead class="table-secondary">
                <tr>
                    <th>NIM Alumni</th>
                    <th>Nama Lengkap</th>
                    <th>Angkatan</th>
                    <th>Email</th>
                    <th>Status Karir</th>
                    <th>Tahun Lulus</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $stmt->fetch(PDO::FETCH_ASSOC)): ?>
                <tr>
                    <td><b><?= htmlspecialchars($row['nim']) ?></b></td>
                    <td><?= htmlspecialchars($row['nama_lengkap']) ?></td>
                    <td><?= htmlspecialchars($row['angkatan']) ?></td>
                    <td><?= htmlspecialchars($row['email']) ?></td>
                    <td><span class="badge bg-info text-dark"><?= htmlspecialchars($row['status_kerja']) ?></span></td>
                    <td><?= htmlspecialchars($row['tahun_lulus']) ?></td>
                    <td>
                        <a href="hapus.php?id=<?= $row['nim'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>