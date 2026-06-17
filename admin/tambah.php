<?php
require_once "../config/database.php";

session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $deskripsi = mysqli_real_escape_string($koneksi, $_POST['deskripsi']);
    $kategori = mysqli_real_escape_string($koneksi, $_POST['kategori']);

    $gambar = '';

    // =============================
    // UPLOAD GAMBAR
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
    // SIMPAN DATABASE
    // =============================
    if (!isset($error)) {

        $query = "INSERT INTO blok (judul, deskripsi, gambar, kategori)
                  VALUES ('$judul', '$deskripsi', '$gambar', '$kategori')";

        if (mysqli_query($koneksi, $query)) {

            // =============================
            // REDIRECT SESUAI KATEGORI
            // =============================
            if ($kategori == "website") {
                header("Location: ../index.php?type=website&pesan=sukses");

            } elseif ($kategori == "aplikasi") {
                header("Location: ../index-2.php?type=aplikasi&pesan=sukses");

            } elseif ($kategori == "js") {
                header("Location: ../index-1.php?type=js&pesan=sukses");

            } else {
                header("Location: ../index.php?pesan=sukses");
            }

            exit;

        } else {
            $error = "Gagal menyimpan: " . mysqli_error($koneksi);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Project</title>
    <link rel="stylesheet" href="../css/style.css">
</head>

<body>

<nav>
    <a href="../index.php">HOME WEBSITE HTML</a>
    <a href="../index-1.php">HOME WEBSITE JavaScript </a>
    <a href="../index-1.php">HOME WEBSITE CSS </a>
    <a href="dashboard.php">DASHBOARD</a>
</nav>

<main>

<h1>Tambah Project</h1>

<?php if (isset($error)) : ?>
    <div style="background:#230404;color:white;padding:12px;border-radius:8px;margin-bottom:15px;">
        <?php echo $error; ?>
    </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

    <label>Kategori Project:</label>
    <select name="kategori" required>
        <option value="website">WEB HTML</option>
        <option value="aplikasi">WEB CSS</option>
        <option value="js"> WEB JavaScript</option>
    </select>

    <br><br>

    <label>Judul Project:</label>
    <input type="text" name="judul" required>

    <label>Deskripsi:</label>
    <textarea name="deskripsi" rows="5" required></textarea>

    <label>Gambar Project:</label>
    <input type="file" name="gambar" accept="image/*">

    <small>Maks 2MB (JPG, PNG, GIF, WEBP)</small>

    <br><br>

    <button type="submit">Simpan Project</button>

</form>

</main>

</body>
</html>