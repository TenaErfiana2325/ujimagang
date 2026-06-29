<?php 
require_once 'config/database.php';
require_once 'models/Guest.php';

$guestModel = new Guest($conn);
$dataTamu = $guestModel->getAll();

// Memanggil susunan header & sidebar baru yang sudah menyatu di atas
include 'views/header.php';
?>

<style>
  /* Menyelaraskan Latar Belakang Area Konten Utama */
  .content-wrapper { 
    background-color: #fff5f7 !important; 
    padding: 20px 25px !important;
  }
  
  .wedding-title-main {
    font-family: 'Great Vibes', cursive;
    color: #ad1457;
    font-size: 2.8rem;
    margin-bottom: 5px;
  }

  /* Desain Banner Dashboard Kotak Pink Komponen Utama */
  .dashboard-main-box {
    background: linear-gradient(45deg, #ff3399, #ff66b2);
    color: white !important;
    border-radius: 20px;
    padding: 22px 30px;
    position: relative;
    box-shadow: 0 8px 25px rgba(255, 51, 153, 0.25);
    margin-bottom: 30px;
    max-width: 350px;
    margin-left: auto;
    margin-right: auto;
  }
  .dashboard-main-box h3 {
    font-size: 2.5rem;
    font-weight: 600;
    margin-bottom: 2px;
    font-family: 'Poppins', sans-serif;
  }
  .dashboard-main-box p {
    font-size: 1rem;
    opacity: 0.9;
    margin: 0;
  }
  .dashboard-main-box .heart-icon-bg {
    position: absolute;
    right: 25px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 4.5rem;
    color: rgba(255, 255, 255, 0.3);
  }

  /* Desain Card Putih Pembalut Tabel */
  .card-table-clean {
    background: #ffffff !important;
    border-radius: 15px !important;
    border: none !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.02) !important;
    padding: 10px;
  }

  .table-title-pinky {
    color: #b81d56;
    font-weight: 600;
    font-size: 1.15rem;
  }

  /* Kustomisasi Judul Kolom Tabel */
  .table thead th {
    background-color: #fff0f5 !important;
    color: #ad1457 !important;
    border-bottom: 2px solid #ffccd5 !important;
    text-transform: uppercase;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.5px;
    vertical-align: middle;
  }

  .badge-kategori-pink {
    background-color: #f3e5f5;
    color: #7b1fa2;
    padding: 6px 12px;
    border-radius: 8px;
    font-weight: 500;
  }

  .btn-cute-action {
    border-radius: 20px !important;
    padding: 6px 16px;
    font-size: 0.85rem;
    font-weight: 500;
    transition: all 0.3s ease;
  }
  
  .btn-cute-action:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 10px rgba(0,0,0,0.1);
  }
</style>

<div class="content-wrapper">
  
  <div class="text-center mb-2">
    <h1 class="wedding-title-main">The Wedding of</h1>
    <h1 class="wedding-title-main">Aqeela Calista & Fattah Fernandez</h1>
  </div>

  <div class="dashboard-main-box text-left">
    <h3>Dashboard</h3>
    <p>Sistem Buku Tamu Digital</p>
    <div class="heart-icon-bg">
      <i class="fas fa-heart"></i>
    </div>
  </div>

  <div class="card card-table-clean">
    <div class="card-header border-0 bg-white d-flex align-items-center justify-content-between p-3">
      <h3 class="table-title-pinky m-0">
        <i class="fas fa-list-alt mr-2"></i> Daftar Hadir Tamu Undangan
      </h3>
      <div class="card-tools ml-auto">
        <a href="views/create.php" class="btn btn-sm btn-cute-action mr-2" style="background-color: #ff66b2; color: white;">
          <i class="fas fa-plus-circle mr-1"></i> Tambah Tamu
        </a>
        <a href="controllers/GuestController.php?action=export_excel" class="btn btn-sm btn-success btn-cute-action mr-2">
          <i class="fas fa-file-excel mr-1"></i> Export Excel
        </a>
        <a href="controllers/GuestController.php?action=export_pdf" class="btn btn-sm btn-danger btn-cute-action">
          <i class="fas fa-file-pdf mr-1"></i> Cetak Laporan
        </a>
      </div>
    </div>

    <div class="card-body table-responsive">
      <table id="example1" class="table table-hover align-middle">
        <thead>
          <tr>
            <th>Nama Tamu</th>
            <th>Alamat</th>
            <th>Kategori</th>
            <th>Ucapan & Doa</th>
            <th>Nominal</th> <th>Status</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php while($row = mysqli_fetch_assoc($dataTamu)): ?>
          <tr>
            <td><strong><?= htmlspecialchars($row['nama_tamu']); ?></strong></td>
            <td><i class="fas fa-map-marker-alt text-muted mr-1"></i> <?= htmlspecialchars($row['alamat']); ?></td>
            <td><span class="badge badge-kategori-pink"><?= htmlspecialchars($row['nama_kategori']); ?></span></td>
            <td style="max-width: 280px;">
              <small class="text-italic" style="color: #c2185b;">"<?= htmlspecialchars($row['ucapan'] ?? '-'); ?>"</small>
            </td>
            
            <td>
               <span class="font-weight-bold" style="color: #28a745;">
                   Rp<?= number_format($row['nominal_amplop'] ?? 0, 0, ',', '.'); ?>
               </span>
            </td>

            <td>
              <?php if($row['status'] == 'Hadir'): ?>
                <span class="badge badge-success p-2" style="border-radius: 8px;"><i class="fas fa-check-circle"></i> Hadir</span>
              <?php else: ?>
                <span class="badge badge-warning p-2" style="border-radius: 8px;">Belum Hadir</span>
              <?php endif; ?>
            </td>
            <td>
              <?php if($row['status'] == 'Belum Hadir'): ?>
                <a href="controllers/GuestController.php?action=checkin&id=<?= $row['id']; ?>" 
                   class="btn btn-xs btn-success text-white mr-1" 
                   style="border-radius: 6px; padding: 4px 10px; background-color: #28a745;"
                   onclick="return confirm('Apakah Anda yakin ingin mengonfirmasi kehadiran tamu ini?')">
                   <i class="fas fa-check mr-1"></i> Konfirmasi
                </a>
              <?php endif; ?>

              <a href="views/cetak_struk.php?id=<?= $row['id']; ?>" target="_blank" class="btn btn-xs btn-secondary" style="border-radius: 6px; padding: 4px 10px;">
                <i class="fas fa-print mr-1"></i> Struk
              </a>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script src="plugins/jquery/jquery.min.js"></script>
<script src="plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="dist/js/adminlte.min.js"></script>

<script>
  $(function () {
    if ($.fn.DataTable && !$.fn.DataTable.isDataTable('#example1')) {
      $('#example1').DataTable({
        "responsive": true,
        "lengthChange": true,
        "autoWidth": false,
        "language": {
          "search": "Search:",
          "lengthMenu": "Show _MENU_ entries"
        }
      });
    }
  });
</script>

<?php 
if (file_exists('views/footer.php')) {
    include 'views/footer.php';
} else {
    include 'footer.php';
}
?>