<?php
include 'functions.php';
if (empty($_SESSION['login']))
  header("location:login.php");
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="icon" href="favicon.ico" />

  <title>SPK Pemilihan Genteng</title>
  <link href="assets/css/sandstone-bootstrap.min.css" rel="stylesheet" />
  <link href="assets/css/general.css" rel="stylesheet" />
  <script src="assets/js/jquery.min.js"></script>
  <script src="assets/js/bootstrap.min.js"></script>
  <script src="assets/js/highcharts.js"></script>
  <script src="assets/js/highcharts-3d.js"></script>
  <script src="assets/js/exporting.js"></script>

  <style>
    html, body {
      height: 100%;
      margin: 0;
    }

    .wrapper {
      min-height: 100%;
      display: flex;
      flex-direction: row;
    }

    .sidebar {
      background-color: #f8f9fa;
      padding: 20px;
      border-right: 1px solid #ddd;
      width: 250px;
    }

    .sidebar a {
      display: block;
      padding: 8px 0;
      color: #333;
    }

    .sidebar a:hover {
      text-decoration: none;
      color: #007bff;
    }

    .main-content {
      flex: 1;
      padding: 20px;
    }

    .header-bar {
      background-color: #337ab7;
      color: white;
      padding: 15px 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .header-title {
      font-size: 20px;
      font-weight: bold;
    }

    .user-menu a {
      color: white;
      margin-left: 15px;
    }

    .user-menu a:hover {
      text-decoration: underline;
    }
  </style>

</head>

<body>
  <!-- HEADER -->
  <div class="header-bar">
    <div class="header-title">SPK Pemilihan Genteng</div>
    <div class="user-menu">
      <?php if ($_SESSION['level'] == 'admin') : ?>
        <a href="?m=user"><span class="glyphicon glyphicon-user"></span> Data User</a>
      <?php endif ?>
      <a href="?m=password"><span class="glyphicon glyphicon-pencil"></span> Ubah Password</a>
      <a href="aksi.php?act=logout"><span class="glyphicon glyphicon-remove-sign"></span> Logout</a>
    </div>
  </div>

  <!-- CONTENT -->
  <div class="wrapper">
    <div class="sidebar">
      <a href="?"><span class="glyphicon glyphicon-home"></span> Beranda</a>
      <a href="?m=alternatif"><span class="glyphicon glyphicon-user"></span> Alternatif</a>
      <a href="?m=kriteria"><span class="glyphicon glyphicon-th-large"></span> Kriteria</a>
      <a href="?m=subkriteria"><span class="glyphicon glyphicon-th-large"></span> SubKriteria</a>
      <strong>Nilai Bobot</strong>
      <a href="?m=rel_alternatif" style="margin-left: 15px;"><span class="glyphicon glyphicon-user"></span> Bobot Alternatif</a>
      <a href="?m=rel_kriteria" style="margin-left: 15px;"><span class="glyphicon glyphicon-th-large"></span> Bobot Kriteria</a>
      <a href="?m=rel_subkriteria" style="margin-left: 15px;"><span class="glyphicon glyphicon-th-large"></span> Bobot Subkriteria</a>
      <a href="?m=hitung"><span class="glyphicon glyphicon-tasks"></span> Perhitungan</a>
    </div>

    <div class="main-content">
      <?php
      if (file_exists($mod . '.php'))
        include $mod . '.php';
      else
        include 'home.php';
      ?>
    </div>
  </div>

  <footer class="footer bg-primary text-white text-center p-2 mt-3">
    <div class="container">
      Sistem Pendukung Keputusan &copy; <?= date('Y') ?>
    </div>
  </footer>
</body>

</html>
