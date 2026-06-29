<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Buku Tamu Pernikahan</title>

  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
  
  <link rel="stylesheet" href="plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="plugins/datatables-bs4/css/dataTables.bootstrap4.min.css">
  <link rel="stylesheet" href="dist/css/adminlte.min.css">

  <style>
    /* Mewarnai Sidebar Utama Menjadi Pink Magenta Sesuai Gambar */
    .main-sidebar {
      background-color: #b81d56 !important;
    }
    /* Warna teks menu utama saat aktif atau melayang */
    .nav-sidebar .nav-link {
      color: #ffffff !important;
      opacity: 0.9;
    }
    .nav-sidebar .nav-link:hover {
      background-color: rgba(255, 255, 255, 0.15) !important;
      opacity: 1;
    }
    /* Menyelaraskan teks judul brand di atas sidebar */
    .brand-link {
      background-color: #ad1457 !important;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1) !important;
    }
    /* Set custom font untuk brand */
    .brand-text-wedding {
      font-family: 'Poppins', sans-serif;
      font-weight: 600;
      font-size: 1.05rem;
      letter-spacing: 0.5px;
    }
  </style>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <nav class="main-header navbar navbar-expand navbar-white navbar-light border-bottom-0" style="background-color: #fff5f7;">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button" style="color: #b81d56;"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
  </nav>

  <aside class="main-sidebar elevation-4">
    <a href="index.php" class="brand-link text-center text-white">
      <span class="brand-text-wedding"><i class="fas fa-heart mr-1"></i> WEDDING SYSTEM</span>
    </a>

    <div class="sidebar px-2">
      <nav class="mt-3">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="index.php" class="nav-link active" style="background-color: rgba(255, 255, 255, 0.2) !important;">
              <i class="nav-icon fas fa-users mr-2"></i>
              <p class="font-weight-bold">Daftar Tamu</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>