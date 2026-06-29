<?php
require_once '../config/database.php';
require_once '../models/Guest.php';

$guestModel = new Guest($conn);
$action = $_GET['action'] ?? '';

// 1. PROSES SIMPAN DATA (CRUD - Create)
if ($action == 'store') {
    $nama = $_POST['nama_tamu'];
    $alamat = $_POST['alamat'];
    $ucapan = $_POST['ucapan'];
    $category_id = $_POST['category_id'];
    $nominal_amplop = $_POST['nominal_amplop'] ?? 0; // Tangkap data nominal baru di sini

    // Panggil fungsi insert di model (pastikan disesuaikan dengan parameter model Anda)
    $simpan = $guestModel->insert($nama, $alamat, $ucapan, $category_id, $nominal_amplop);

    if ($simpan) {
        echo "<script>alert('Terima kasih telah mengisi buku tamu!'); window.location.href='../index.php';</script>";
    } else {
        echo "<script>alert('Gagal menyimpan data'); window.history.back();</script>";
    }
    exit;
}

// 2. PROSES UPDATE STATUS CHECKIN (Konfirmasi Kehadiran)
if ($action == 'checkin') {
    $id = $_GET['id'];
    
    // Memanggil fungsi checkIn yang ada pada model Guest
    $guestModel->checkIn($id);
    
    echo "<script>
            alert('Konfirmasi kehadiran berhasil!');
            window.location.href = '../index.php';
          </script>";
    exit;
}

// 3. EXPORT EXCEL
if ($action == 'export_excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Buku_Tamu_Wedding_Report.xls");
    
    // Header Kolom Excel
    echo "Nama Tamu\tAlamat\tKategori\tUcapan Pengantin\tStatus Kehadiran\n";
    
    $data = $guestModel->getAll();
    while($row = mysqli_fetch_assoc($data)) {
        echo $row['nama_tamu']."\t".
             $row['alamat']."\t".
             $row['nama_kategori']."\t".
             $row['ucapan']."\t".
             $row['status']."\n";
    }
    exit;
}

// 4. EXPORT PDF LAPORAN
if ($action == 'export_pdf') {
    echo "<script>window.print();</script>";
    $data = $guestModel->getAll();
    echo "<h2 style='text-align:center;'>LAPORAN DAFTAR HADIR DAN UCAPAN BUKU TAMU</h2>";
    echo "<table border='1' width='100%' cellpadding='8' cellspacing='0'>";
    echo "<tr style='background-color:#f2f2f2;'><th>Nama Tamu</th><th>Alamat</th><th>Kategori</th><th>Ucapan</th><th>Status</th></tr>";
    while($row = mysqli_fetch_assoc($data)) {
        echo "<tr>
                <td><b>{$row['nama_tamu']}</b></td>
                <td>{$row['alamat']}</td>
                <td>{$row['nama_kategori']}</td>
                <td><i>{$row['ucapan']}</i></td>
                <td>{$row['status']}</td>
              </tr>";
    }
    echo "</table>";
    exit;
}
?>