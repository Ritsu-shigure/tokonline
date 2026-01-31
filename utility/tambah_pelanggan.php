<?php
include '../config/koneksi.php';


if (isset($_POST['tambah'])) {
  $id_pelanggan = mysqli_real_escape_string($koneksi, $_POST['id_pelanggan']);
  $nama   = mysqli_real_escape_string($koneksi, $_POST['nama']);
  $alamat = mysqli_real_escape_string($koneksi, $_POST['alamat']);
  $no_hp  = mysqli_real_escape_string($koneksi, $_POST['no_hp']);

  $tgl_daftar = !empty($_POST['tgl_daftar']) ? $_POST['tgl_daftar'] : date('Y-m-d');

  $sql = "INSERT INTO pelanggan (id_pelanggan, nama, alamat, no_hp, tgl_daftar) 
            VALUES ('$id_pelanggan', '$nama', '$alamat', '$no_hp', '$tgl_daftar')";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil ditambahkan!'); window.location='../api/pelanggan.php';</script>";
  } else {
    echo "error: " . mysqli_error($koneksi);
  }
}

$ambil_pelanggan = mysqli_query($koneksi, "SELECT * FROM pelanggan");

?>

<!DOCTYPE html>
<html lang="en">
<?php include '../includes/header.php'; ?>

<body>
  <div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>
    <div class="content">
      <?php include '../includes/navbar.php'; ?>
      <div class="main">
        <main class="container my-4">
          <section class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h4 class="mb-0">tambah pelanggan baru</h4>
              <a href="../api/pelanggan.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="row">
                <div class="col-md-4 mb-3">
                  <label class="form-label fw-bold">id pelanggan</label>
                  <input type="text" name="id_pelanggan" class="form-control" placeholder="contoh: PG16" required>
                </div>
                <div class="col-md-8 mb-3">
                  <label class="form-label fw-bold">nama pelanggan</label>
                  <input type="text" name="nama" class="form-control" placeholder="masukkan nama pelanggan" required>
                </div>

                <div class="col-md-12 mb-3">
                  <label class="form-label fw-bold">alamat</label>
                  <textarea name="alamat" class="form-control" rows="2" placeholder="masukkan alamat lengkap" required></textarea>
                </div>

                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">no hp</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-phone"></i></span>
                    <input type="text" name="no_hp" class="form-control" placeholder="08xxxxxxxxxx" required>
                  </div>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label fw-bold">tanggal daftar</label>
                  <input type="date" name="tgl_daftar" class="form-control" value="<?php echo date('Y-m-d'); ?>">
                  <div class="form-text text-muted">biarkan jika ingin menggunakan tanggal hari ini.</div>
                </div>
              </div>

              <div class="mt-4">
                <button type="submit" name="tambah" class="btn btn-warning text-white w-100 fw-bold py-2">
                  <i class="fas fa-save me-2"></i> simpan pelanggan
                </button>
              </div>
            </form>
          </section>
        </main>
      </div>
      <?php include '../includes/footer.php'; ?>
    </div>
  </div>
</body>

</html>