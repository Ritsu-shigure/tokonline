<?php
include("../config/koneksi.php");

// 1. ambil data pesanan yang BELUM ada di tabel pengiriman (mencegah duplicate id_pesanan)
$query_pesanan = mysqli_query($koneksi, "
    SELECT h.id_pesanan 
    FROM header_pesanan h 
    LEFT JOIN pengiriman p ON h.id_pesanan = p.id_pesanan 
    WHERE p.id_pesanan IS NULL 
    ORDER BY h.id_pesanan DESC
");

// 2. ambil data kurir dari tabel kurir
$query_kurir = mysqli_query($koneksi, "SELECT id_kurir, nama_kurir FROM kurir ORDER BY nama_kurir ASC");

// logika simpan data
if (isset($_POST['simpan'])) {
    $id_pengiriman = $_POST['id_pengiriman'];
    $id_pesanan    = $_POST['id_pesanan'];
    $id_kurir      = $_POST['id_kurir'];
    $tgl_kirim     = $_POST['tgl_kirim'];
    $no_resi       = $_POST['no_resi'];
    $status_kirim  = $_POST['status_kirim'];

    // cek apakah no_resi sudah digunakan (karena no_resi bersifat UNIQUE di database)
    $cek_resi = mysqli_query($koneksi, "SELECT no_resi FROM pengiriman WHERE no_resi = '$no_resi'");
    
    if (mysqli_num_rows($cek_resi) > 0 && !empty($no_resi)) {
        echo "<script>alert('error: nomor resi sudah terdaftar! gunakan nomor lain.'); window.history.back();</script>";
    } else {
        $insert = mysqli_query($koneksi, "INSERT INTO pengiriman (id_pengiriman, id_pesanan, id_kurir, tgl_kirim, no_resi, status_kirim) 
                                          VALUES ('$id_pengiriman', '$id_pesanan', '$id_kurir', '$tgl_kirim', '$no_resi', '$status_kirim')");

        if ($insert) {
            echo "<script>alert('data pengiriman berhasil ditambahkan!'); window.location.href='../api/pengiriman.php';</script>";
        } else {
            echo "<script>alert('gagal simpan: " . mysqli_error($koneksi) . "');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include '../includes/header.php'; ?>

<body class="bg-light">
  <div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div class="content">
      <?php include '../includes/navbar.php'; ?>
      <div class="main">
        <main class="container py-5">
          <div class="row justify-content-center">
            <div class="col-lg-8">
              
              <div class="d-flex align-items-center mb-4">
                <a href="../api/pengiriman.php" class="btn btn-outline-secondary btn-sm rounded-circle me-3">
                  <i class="fas fa-arrow-left"></i>
                </a>
                <h3 class="fw-bold mb-0">input data pengiriman baru</h3>
              </div>

              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                  <form action="" method="POST">
                    <div class="row g-4">
                      
                      <div class="col-md-6">
                        <label class="form-label fw-semibold">id pengiriman</label>
                        <input type="text" name="id_pengiriman" class="form-control" placeholder="contoh: PGK51" required>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">pilih id pesanan</label>
                        <select name="id_pesanan" class="form-select" required>
                          <option value="" disabled selected>-- pilih pesanan --</option>
                          <?php while($p = mysqli_fetch_assoc($query_pesanan)): ?>
                            <option value="<?= $p['id_pesanan']; ?>"><?= $p['id_pesanan']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">kurir ekspedisi</label>
                        <select name="id_kurir" class="form-select" required>
                          <option value="" disabled selected>-- pilih kurir --</option>
                          <?php while($k = mysqli_fetch_assoc($query_kurir)): ?>
                            <option value="<?= $k['id_kurir']; ?>"><?= $k['nama_kurir']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">tanggal kirim</label>
                        <input type="date" name="tgl_kirim" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">nomor resi</label>
                        <input type="text" name="no_resi" class="form-control" placeholder="contoh: RESI-051JNE">
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">status pengiriman</label>
                        <select name="status_kirim" class="form-select" required>
                          <option value="Menunggu Pengiriman">Menunggu Pengiriman</option>
                          <option value="Sedang Diproses">Sedang Diproses</option>
                          <option value="Sedang Dikirim">Sedang Dikirim</option>
                          <option value="Sudah Diterima">Sudah Diterima</option>
                        </select>
                      </div>

                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                      <button type="reset" class="btn btn-light px-4 border">batal</button>
                      <button type="submit" name="simpan" class="btn btn-primary px-5 shadow-sm">simpan pengiriman</button>
                    </div>
                  </form>
                </div>
              </div>

            </div>
          </div>
        </main>
      </div>
      <?php include '../includes/footer.php'; ?>
    </div>
  </div>
</body>
</html>