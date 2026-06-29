<?php
// views/create.php
require_once '../config/database.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Buku Tamu Digital</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&family=Great+Vibes&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
  
  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background-color: #fff5f7;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .form-container {
      background: #ffffff;
      border-radius: 15px;
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
      padding: 30px;
      width: 100%;
      max-width: 500px;
      margin: 20px;
    }
    .form-title {
      font-size: 1.8rem;
      font-weight: 600;
      color: #ff66b2;
      text-align: center;
      margin-bottom: 5px;
    }
    .form-subtitle {
      text-align: center;
      font-size: 0.85rem;
      color: #777;
      margin-bottom: 25px;
    }
    .form-group {
      margin-bottom: 18px;
    }
    .form-group label {
      display: block;
      font-size: 0.85rem;
      font-weight: 500;
      color: #ad1457;
      margin-bottom: 6px;
    }
    .form-group label i {
      margin-right: 5px;
    }
    .form-control {
      width: 100%;
      padding: 10px 12px;
      font-size: 0.9rem;
      border: 1px solid #ffccd5;
      border-radius: 8px;
      box-sizing: border-box;
      outline: none;
      transition: border-color 0.3s ease;
    }
    .form-control:focus {
      border-color: #ff66b2;
    }
    textarea.form-control {
      resize: none;
      height: 80px;
    }
    .btn-submit {
      width: 100%;
      background-color: #ff66b2;
      color: white;
      border: none;
      padding: 12px;
      font-size: 0.95rem;
      font-weight: 500;
      border-radius: 25px;
      cursor: pointer;
      box-shadow: 0 4px 10px rgba(255, 102, 178, 0.3);
      transition: all 0.3s ease;
      margin-top: 10px;
    }
    .btn-submit:hover {
      background-color: #ff3399;
      transform: translateY(-1px);
    }
    .btn-back {
      display: block;
      text-align: center;
      width: 100%;
      background-color: #ffeef4;
      color: #ad1457;
      text-decoration: none;
      padding: 10px;
      font-size: 0.85rem;
      font-weight: 500;
      border-radius: 25px;
      box-sizing: border-box;
      margin-top: 12px;
      transition: all 0.3s ease;
    }
    .btn-back:hover {
      background-color: #ffd5e5;
    }
  </style>
</head>
<body>

<div class="form-container">
  <div class="form-title">Buku Tamu Digital</div>
  <div class="form-subtitle">Silakan isi daftar hadir Anda di bawah ini</div>

  <form action="../controllers/GuestController.php?action=store" method="POST">
    
    <div class="form-group">
      <label><i class="fas fa-user"></i> Nama Lengkap</label>
      <input type="text" name="nama_tamu" class="form-control" placeholder="Masukkan nama Anda" required>
    </div>

    <div class="form-group">
      <label><i class="fas fa-map-marker-alt"></i> Alamat / Asal Kota</label>
      <input type="text" name="alamat" class="form-control" placeholder="Masukkan kota asal" required>
    </div>

    <div class="form-group">
      <label><i class="fas fa-tags"></i> Kategori Undangan</label>
      <select name="category_id" class="form-control" required>
        <option value="">-- Pilih Kategori --</option>
        <option value="1">VIP</option>
        <option value="2">Keluarga</option>
        <option value="3">Teman Kuliah</option>
      </select>
    </div>

    <div class="form-group">
      <label><i class="fas fa-money-bill-wave"></i> Nominal Amplop (Rp)</label>
      <input type="number" name="nominal_amplop" class="form-control" placeholder="Contoh: 100000 (Isi 0 jika kosong)" min="0" value="0">
    </div>

    <div class="form-group">
      <label><i class="fas fa-comment-dots"></i> Ucapan untuk Mempelai</label>
      <textarea name="ucapan" class="form-control" placeholder="Tulis doa & ucapan selamat Anda..."></textarea>
    </div>

    <button type="submit" class="btn-submit"><i class="fas fa-heart"></i> Simpan Kehadiran</button>
    
    <a href="../index.php" class="btn-back"><i class="fas fa-arrow-left"></i> Kembali ke Dashboard</a>
  </form>
</div>

</body>
</html>