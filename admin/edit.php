<?php
require_once "../config/database.php";

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

// ambil ID dari URL
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: dashboard.php");
    exit;
}

// ambil data lama
$data = mysqli_fetch_assoc(
    mysqli_query($koneksi, "SELECT * FROM blok WHERE id='$id'")
);

if (!$data) {
    header("Location: dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    $gambar = $data['gambar']; // default gambar lama

    // =============================
    // UPLOAD GAMBAR BARU (jika ada)
    // =============================
    if (!empty($_FILES['gambar']['name'])) {

        $tipe_ok = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];

        if (in_array($_FILES['gambar']['type'], $tipe_ok)) {

            if ($_FILES['gambar']['size'] <= 2000000) {

                $ext = pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION);
                $gambar = time() . '.' . $ext;

                move_uploaded_file(
                    $_FILES['gambar']['tmp_name'],
                    '../uploads/' . $gambar
                );

            } else {
                $error = "Ukuran gambar maksimal 2MB!";
            }

        } else {
            $error = "Format gambar tidak didukung!";
        }
    }

    // =============================
    // UPDATE DATABASE
    // =============================
    if (!isset($error)) {

        $query = "UPDATE blok SET 
                    judul='$judul',
                    deskripsi='$deskripsi',
                    kategori='$kategori',
                    gambar='$gambar'
                  WHERE id='$id'";

        if (mysqli_query($koneksi, $query)) {

            // redirect sesuai kategori
            if ($kategori == "website") {
                header("Location: ../index.php?type=website&pesan=update_sukses");

            } elseif ($kategori == "aplikasi") {
                header("Location: ../index-2.php?type=aplikasi&pesan=update_sukses");

            } elseif ($kategori == "js") {
                header("Location: ../index-1.php?type=js&pesan=update_sukses");

            } else {
                header("Location: ../index.php?pesan=update_sukses");
            }

            exit;

        } else {
            $error = "Gagal update: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Project</title>

    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<nav>
    <a href="../index.php">LIHAT WEBSITE</a>
    <a href="dashboard.php">DASHBOARD</a>
    <a href="tambah.php">TAMBAH PROJECT</a>
</nav>

<form method="POST" enctype="multipart/form-data">

    <label>Kategori Project:</label>
    <select name="kategori" required>
        <option value="website" <?= $data['kategori']=="website"?'selected':'' ?>>Website</option>
        <option value="aplikasi" <?= $data['kategori']=="aplikasi"?'selected':'' ?>>Aplikasi</option>
        <option value="js" <?= $data['kategori']=="js"?'selected':'' ?>>JavaScript</option>
    </select>

    <br><br>

    <label>Judul Project:</label>
    <input type="text" name="judul" value="<?= $data['judul'] ?>" required>

    <label>Deskripsi:</label>
    <textarea name="deskripsi" rows="5" required><?= $data['deskripsi'] ?></textarea>

    <label>Gambar Lama:</label><br>
    <?php if ($data['gambar']) : ?>
        <img src="../uploads/<?= $data['gambar'] ?>" width="150">
    <?php endif; ?>

    <br><br>

    <label>Ganti Gambar (opsional):</label>
    <input type="file" name="gambar" accept="image/*">

    <br><br>

    <button type="submit">Update Project</button>

</form>

</body>
</html>