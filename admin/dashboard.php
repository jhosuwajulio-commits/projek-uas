<?php
require_once "../config/database.php";
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

$admin_nama = $_SESSION['admin_nama'] ?? 'Admin';

$query = "SELECT * FROM blok ORDER BY id DESC";
$result = mysqli_query($koneksi, $query);

// CEK ERROR QUERY (PENTING)
if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}

$pesan = $_GET['pesan'] ?? "";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>
<nav>
    <a href="../index.php">LIHAT WEBSITE HTML</a>
    <a href="../index-1.php">LIHAT WEBSITE JavaScript</a>
    <a href="../index-2.php">LIHAT WEBSITE CSS</a>
    <a href="dashboard.php">DASHBOARD</a>
    <a href="tambah.php">TAMBAH PROJECT</a>

    <span style="color:#facc15;margin-left:auto;">
        <?= htmlspecialchars($admin_nama); ?>
    </span>

    <a href="logout.php" style="color:#000;">LOGOUT</a>
</nav>

<main>
    <h1>Dashboard Admin</h1>

    <?php if ($pesan == 'sukses') : ?>
        <div style="background:#16a34a;color:white;padding:12px;border-radius:8px;margin-bottom:15px;">
            Data Berhasil Ditambahkan!
        </div>
    <?php elseif ($pesan == 'update') : ?>
        <div style="background:#0ea5e9;color:white;padding:12px;border-radius:8px;margin-bottom:15px;">
            Data Berhasil Update!
        </div>
    <?php elseif ($pesan == 'hapus') : ?>
        <div style="background:#ef4444;color:white;padding:12px;border-radius:8px;margin-bottom:15px;">
            Data Berhasil Dihapus!
        </div>
    <?php endif; ?>

    <a href="tambah.php"
       style="display:inline-block;background:#000;color:white;padding:10px 20px;border-radius:8px;text-decoration:none;margin-bottom:20px;">
       Tambah Project Baru
    </a>

    <div class="bungkus">
        <table style="width:70%;border-collapse:collapse;background:#1e1e1e;color:white;border-radius:10px;">
            <thead>
                <tr style="background:#000;color:#fff;">
                    <th style="padding:12px;text-align:left;">NO</th>
                    <th style="padding:12px;text-align:left;">JUDUL</th>
                    <th style="padding:12px;text-align:left;">TANGGAL</th>
                    <th style="padding:12px;text-align:left;">AKSI</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0) : ?>
                    <?php $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($result)) : ?>
                        <tr style="border-bottom:1px solid #444;">
                            <td style="padding:12px;"><?= $no++; ?></td>
                            <td style="padding:12px;font-weight:bold;">
                                <?= htmlspecialchars($row['judul']); ?>
                            </td>
                            <td style="padding:12px;">
                                <?= htmlspecialchars($row['tanggal']); ?>
                            </td>
                            <td style="padding:12px;">
                                <a href="edit.php?id=<?= $row['id']; ?>" style="color:aqua;">EDIT</a>
                                <a href="hapus.php?id=<?= $row['id']; ?>" style="color:#ef4444;">HAPUS</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr>
                        <td colspan="4" style="padding:15px;text-align:center;">
                            Tidak ada data
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</main>
</body>
</html>