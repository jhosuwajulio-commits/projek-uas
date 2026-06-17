<?php
session_start();
session_destroy();
header("Location: login.php");
exit;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document saya </title>
</head>
<body>
    <main>
    <nav>
        <a href="../index.php"> Website</a>
        <a href="dashboard.php">  Dashboard</a>
        <a href="tambah.php"> Tambah</a>
         <span style="color:#facc15;margin-left:auto;">
            <?php echo $admin_nama; ?>
         </span>
         <a href="logout.php" style="color:#ef4444;"> logout</a>
</nav>
</main>
</body>
</html>