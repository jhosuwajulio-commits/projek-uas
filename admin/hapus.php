<?php

require_once "../config/database.php";

$id = $_GET['id'];

$query = "DELETE FROM blok WHERE id = $id";
if (mysqli_query($koneksi, $query)) {

header("Location: dashboard.php?pesan=hapus");
exit;
} else {
    echo " Gagal menghapus: " . mysqli_error($koneksi);
}
?>