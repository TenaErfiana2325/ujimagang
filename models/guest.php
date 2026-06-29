<?php
// models/Guest.php

class Guest {
    // Properti untuk menyimpan koneksi database
    private $conn;

    // 1. CONSTRUCTOR (Ini yang memperbaiki error 'null given' kamu)
    public function __construct($db_connection) {
        $this->conn = $db_connection;
    }

    // 2. FUNGSI AMBIL SEMUA DATA (Termasuk nama_kategori)
    public function getAll() {
        $query = "SELECT guests.*, categories.nama_kategori 
                  FROM guests 
                  LEFT JOIN categories ON guests.category_id = categories.id 
                  ORDER BY guests.id DESC";
        return mysqli_query($this->conn, $query);
    }

    // 3. FUNGSI INSERT DATA (Sudah mendukung nominal_amplop)
    public function insert($nama, $alamat, $ucapan, $category_id, $nominal_amplop) {
        // Membersihkan data dari karakter aneh (SQL Injection Protection)
        $nama = mysqli_real_escape_string($this->conn, $nama);
        $alamat = mysqli_real_escape_string($this->conn, $alamat);
        $ucapan = mysqli_real_escape_string($this->conn, $ucapan);
        $category_id = (int)$category_id;
        
        // Menghilangkan titik jika user menginput format uang (contoh: 500.000 menjadi 500000)
        $nominal_amplop = str_replace('.', '', $nominal_amplop);
        $nominal_amplop = (int)$nominal_amplop;

        $query = "INSERT INTO guests (nama_tamu, alamat, ucapan, category_id, nominal_amplop, status) 
                  VALUES ('$nama', '$alamat', '$ucapan', '$category_id', '$nominal_amplop', 'Belum Hadir')";
                  
        return mysqli_query($this->conn, $query);
    }

    // 4. FUNGSI CHECKIN (Mengubah status menjadi Hadir)
    public function checkIn($id) {
        $id = (int)$id;
        $query = "UPDATE guests SET status = 'Hadir' WHERE id = $id";
        return mysqli_query($this->conn, $query);
    }
}
?>