<?php
require_once "config/database.php";
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Halaman Tutorial</title>

  <style>
    body{
      margin:0;
      font-family:Arial, sans-serif;
      background:#f5f7fa;
      color:#333;
    }

    header{
      background:linear-gradient(135deg,#007bff,#00bfff);
      color:white;
      text-align:center;
      padding:40px 20px;
    }

    header h1{
      margin:0;
      font-size:38px;
    }

    nav{
      background:#222;
      padding:14px;
      text-align:center;
    }

    nav a{
      color:white;
      text-decoration:none;
      margin:0 15px;
      font-weight:bold;
    }

    nav a:hover{
      color:#00bfff;
    }

    .container{
      width:90%;
      max-width:1000px;
      margin:30px auto;
    }

    .tutorial-card{
      background:white;
      margin-bottom:25px;
      border-radius:12px;
      overflow:hidden;
      box-shadow:0 4px 10px rgba(0,0,0,0.1);
      transition:0.3s;
    }

    .tutorial-card:hover{
      transform:translateY(-5px);
    }

    .tutorial-card img{
      width:100%;
      height:250px;
      object-fit:cover;
    }

    .tutorial-content{
      padding:20px;
    }

    .tutorial-content h2{
      margin-top:0;
      color:#007bff;
    }

    .tutorial-content p{
      line-height:1.7;
    }

    .btn{
      display:inline-block;
      margin-top:15px;
      background:#007bff;
      color:white;
      padding:10px 18px;
      text-decoration:none;
      border-radius:6px;
    }

    .btn:hover{
      background:#0056b3;
    }

    footer{
      background:#222;
      color:white;
      text-align:center;
      padding:20px;
      margin-top:40px;
    }

    @media(max-width:768px){
      header h1{
        font-size:28px;
      }

      .tutorial-card img{
        height:200px;
      }
    }
  </style>
</head>
<body>

  <header>
    <h1>Tutorial Web Programming</h1>
    <p>Belajar coding dari dasar sampai mahir</p>
  </header>

  <nav>
    <a href="#html">html</a>
    <a href="#css">css</a>
    <a href="#js">JavaScript</a>
    <a href="about.php.">Kontak</a>
  </nav>

  <div class="container">

    <div class="tutorial-card" id="html">
      <img src="https://picsum.photos/1000/400?random=1">

      <div class="tutorial-content">
        <h2 >Belajar HTML Dasar</h2>

        <p>
          HTML adalah bahasa utama untuk membuat struktur website.
          Pada tutorial ini kamu akan belajar heading, paragraf,
          gambar, link, dan tabel.
        </p>

        <a href="index.php" class="btn">Baca Tutorial</a>
      </div>
    </div>

    <div class="tutorial-card" id="css">
      <img src="https://picsum.photos/1000/400?random=2">

      <div class="tutorial-content">
        <h2 >Belajar CSS Modern</h2>

        <p>
          CSS digunakan untuk mempercantik tampilan website.
          Kamu akan belajar warna, layout, flexbox,
          grid, animasi, dan responsive design.
        </p>

        <a href="index-2.php" class="btn">Baca Tutorial</a>
      </div>
    </div>

    <div class="tutorial-card" id="js">
      <img src="https://picsum.photos/1000/400?random=3">

      <div class="tutorial-content">
        <h2 >JavaScript untuk Pemula</h2>

        <p>
          JavaScript membuat website menjadi interaktif.
          Mulai dari alert, button click,
          manipulasi DOM, hingga membuat aplikasi sederhana.
        </p>

        <a href="index-1.php" class="btn">Baca Tutorial</a>
      </div>
    </div>

  </div>

  <footer>
    <p>© 2026 Tutorial Coding Indonesia</p>
  </footer>

</body>
</html>