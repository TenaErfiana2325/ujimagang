<?php
require_once '../config/database.php';

$id = $_GET['id'];
$query = "SELECT guests.*, categories.nama_kategori 
          FROM guests 
          JOIN categories ON guests.category_id = categories.id 
          WHERE guests.id = $id";
$result = mysqli_query($conn, $query);
$row = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Struk Kehadiran_<?= $row['id'] ?></title>
    <style>
        @page { size: 80mm 100mm; margin: 0; }
        body { font-family: 'Courier New', Courier, monospace; width: 70mm; margin: 5mm; font-size: 12px; }
        .text-center { text-align: center; }
        .line { border-bottom: 1px dashed #000; margin: 5px 0; }
    </style>
</head>
<body onload="window.print()">
    <div class="text-center">
        <h3>WEDDING INVITATION</h3>
        <p>Terima Kasih Atas Kehadiran Anda</p>
    </div>
    <div class="line"></div>
    <p>Nama   : <b><?= htmlspecialchars($row['nama_tamu']) ?></b></p>
    <p>Asal   : <?= htmlspecialchars($row['alamat']) ?></p>
    <p>Zonasi : <?= $row['nama_kategori'] ?></p>
    <p>Status : <?= $row['status'] ?></p>
    <div class="line"></div>
    <div class="text-center">
        <p>Silakan tukarkan struk ini<br>dengan Souvenir Pernikahan</p>
        <p>~ S&K Berlaku ~</p>
    </div>
</body>
</html>