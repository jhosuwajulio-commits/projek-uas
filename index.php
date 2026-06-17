<?php

require_once 'config/database.php';



$keyword = isset($_GET['cari']) ? $_GET['cari'] : '';

if ($keyword) {
    $query = "SELECT * FROM blok 
              WHERE kategori='website'
              AND (judul LIKE '%$keyword%' 
              OR deskripsi LIKE '%$keyword%')
              ORDER BY tanggal DESC";
} else {
    $query = "SELECT * FROM blok 
              WHERE kategori='website'
              ORDER BY tanggal DESC";
}

$result = mysqli_query($koneksi, $query);
$total = mysqli_num_rows($result);



?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio</title>

    <link rel="stylesheet" href="css/style.css">
</head>

<body>

<nav>
    <a href="admin/dashboard.php">HOME ADMIN</a>
    <a href="tampilan-awal.php">HOME</a>

    <form method="GET" style="display:flex; gap:10px; margin-bottom:15px;">
        <input
            type="text"
            name="cari"
            placeholder="Cari project..."
            value="<?php echo $keyword; ?>"
            style="flex:1;"
        >

        <button type="submit">Cari</button>
    </form>

    <?php if ($keyword) : ?>

        <p style="color:#000; margin-bottom:15px;">

            Hasil pencarian "<?php echo $keyword; ?>"

            <strong>
                : <?php echo $total; ?> data ditemukan
            </strong>

            <a href="index.php" style="color:#000;">
                Lihat Semua
            </a>

        </p>

    <?php endif; ?>

</nav>

<main>

<?php while ($project = mysqli_fetch_assoc($result)) : ?>

    <div class="skill-card">

        <?php if ($project['gambar']) : ?>

            <img
                src="uploads/<?php echo $project['gambar']; ?>"
                alt="<?php echo $project['judul']; ?>"
                style="width:950px; border-radius:10px;"
            >

        <?php else : ?>

            <div style="
                width:150px;
                height:100px;
                background:#334155;
                border-radius:10px;
            ">
            </div>

        <?php endif; ?>

        <div>

            <h2>
                <?php echo $project['judul']; ?>
            </h2>

            <p class="des">
                <?php echo $project['deskripsi']; ?>
            </p>

        </div>

    </div>

<?php endwhile; ?>

</main>

<footer>
    <p>&copy; 2026 Julio Jhosuwa Sadsuitubun</p>
</footer>

</body>
</html>