<?php
include("../config/koneksi.php");

// ambil data untuk dropdown (opsional, agar user tinggal pilih)
$pelanggan = mysqli_query($koneksi, "SELECT id_pelanggan, nama FROM pelanggan");
$metode    = mysqli_query($koneksi, "SELECT id_metode, nama_metode FROM metode_pembayaran");
$kurir     = mysqli_query($koneksi, "SELECT id_kurir, nama_kurir FROM kurir");
$status    = mysqli_query($koneksi, "SELECT id_status, Nama_status FROM status_pesanan");

// logika simpan data
if (isset($_POST['simpan'])) {
    $id_pesanan = $_POST['id_pesanan'];
    $id_pelanggan = $_POST['id_pelanggan'];
    $id_metode = $_POST['id_metode'];
    $id_kurir = $_POST['id_kurir'];
    $tanggal = $_POST['tanggal_pesanan'];
    $total = $_POST['total_bayar'];
    $id_status = $_POST['id_status'];

    $insert = mysqli_query($koneksi, "INSERT INTO header_pesanan VALUES ('$id_pesanan', '$id_pelanggan', '$id_metode', '$id_kurir', '$tanggal', '$total', '$id_status')");

if ($insert) {
    echo "<script>
            alert('data berhasil disimpan');
            window.location.href='../api/pesanan.php';
          </script>";
    exit();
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
                <a href="../api/pesanan.php" class="btn btn-outline-secondary btn-sm rounded-circle me-3">
                  <i class="fas fa-arrow-left"></i>
                </a>
                <h3 class="fw-bold mb-0">tambah pesanan baru</h3>
              </div>

              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                  <form action="" method="POST">
                    
                    <div class="row g-3">
                      <div class="col-md-6">
                        <label class="form-label fw-semibold">id pesanan</label>
                        <input type="text" name="id_pesanan" class="form-control" placeholder="contoh: ORD51" required>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">tanggal & waktu</label>
                        <input type="datetime-local" name="tanggal_pesanan" class="form-control" value="<?php echo date('Y-m-d\TH:i'); ?>" required>
                      </div>

                      <div class="col-md-12">
                        <label class="form-label fw-semibold">pilih pelanggan</label>
                        <select name="id_pelanggan" class="form-select" required>
                          <option value="" disabled selected>pilih pelanggan...</option>
                          <?php while($p = mysqli_fetch_assoc($pelanggan)): ?>
                            <option value="<?= $p['id_pelanggan']; ?>"><?= $p['nama']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">metode pembayaran</label>
                        <select name="id_metode" class="form-select" required>
                          <option value="" disabled selected>pilih metode...</option>
                          <?php while($m = mysqli_fetch_assoc($metode)): ?>
                            <option value="<?= $m['id_metode']; ?>"><?= $m['nama_metode']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">jasa kurir</label>
                        <select name="id_kurir" class="form-select" required>
                          <option value="" disabled selected>pilih kurir...</option>
                          <?php while($k = mysqli_fetch_assoc($kurir)): ?>
                            <option value="<?= $k['id_kurir']; ?>"><?= $k['nama_kurir']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">total bayar (rp)</label>
                        <div class="input-group">
                          <span class="input-group-text bg-light border-end-0">rp</span>
                          <input type="number" name="total_bayar" class="form-control border-start-0" placeholder="0" required>
                        </div>
                      </div>

                      <div class="col-md-6">
                        <label class="form-label fw-semibold">status pesanan</label>
                        <select name="id_status" class="form-select" required>
                          <?php while($s = mysqli_fetch_assoc($status)): ?>
                            <option value="<?= $s['id_status']; ?>"><?= $s['Nama_status']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                    </div>

                    <hr class="my-4 text-muted">

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                      <button type="reset" class="btn btn-light px-4">reset</button>
                      <button type="submit" name="simpan" class="btn btn-primary px-5 shadow-sm">simpan pesanan</button>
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
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>