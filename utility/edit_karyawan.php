<?php
include '../config/koneksi.php';

if (isset($_GET['id_karyawan'])) {
  $id = mysqli_real_escape_string($koneksi, $_GET['id_karyawan']);
  $query = mysqli_query($koneksi, "SELECT * FROM karyawan WHERE id_karyawan='$id'");
  $data = mysqli_fetch_assoc($query);

  // jika data tidak ditemukan
  if (!$data) {
    echo "<script>alert('data tidak ditemukan!'); window.location='karyawan.php';</script>";
  }
} else {
  header("Location: karyawan.php");
}

if (isset($_POST['update'])) {
  $nama   = mysqli_real_escape_string($koneksi, $_POST['Nama_Karyawan']);
  $jabatan  = mysqli_real_escape_string($koneksi, $_POST['Jabatan']);
  $gaji  = mysqli_real_escape_string($koneksi, $_POST['Gaji']);
  $id_gudang = mysqli_real_escape_string($koneksi, $_POST['id_gudang']);

  $sql = "UPDATE karyawan SET 
            Nama_Karyawan='$nama', 
            Jabatan='$jabatan', 
            Gaji='$gaji', 
            id_gudang='$id_gudang'
            WHERE id_karyawan='$id'";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil diperbarui!'); window.location='../api/karyawan.php';</script>";
  } else {
    echo "error: " . mysqli_error($koneksi);
  }
}

$ambil_gudang = mysqli_query($koneksi, "SELECT * FROM gudang");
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
              <h4 class="mb-0">edit karyawan: <?php echo $data['id_karyawan']; ?></h4>
              <a href="../api/karyawan.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">nama karyawan</label>
                <input type="text" name="Nama_Karyawan" class="form-control" value="<?php echo $data['Nama_Karyawan']; ?>" required>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">jabatan</label>
                  <input type="text" name="Jabatan" class="form-control" value="<?php echo $data['Jabatan']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">gaji</label>
                  <input type="number" name="Gaji" class="form-control" value="<?php echo $data['Gaji']; ?>" required>
                </div>
              </div>
              <div class="col-md-12 mb-3">
                <label class="form-label fw-bold">lokasi gudang penempatan</label>
                <div class="input-group">
                  <span class="input-group-text bg-light">
                    <i class="fas fa-warehouse text-warning"></i>
                  </span>
                  <select name="id_gudang" class="form-select" required>
                    <option value="" disabled selected>-- pilih gudang tempat bekerja --</option>

                    <?php
                    while ($k = mysqli_fetch_assoc($ambil_gudang)) {
                      $selected = ($k['id_gudang'] == $data['id_gudang']) ? 'selected' : '';
                    ?>
                      <option value="<?php echo $k['id_gudang']; ?>" <?php echo $selected; ?>>
                        <?php echo htmlspecialchars($k['Nama_Gudang']); ?>
                      </option>
                    <?php } ?>

                  </select>
                </div>
                <div class="form-text">pilih lokasi gudang utama atau cabang sesuai penempatan karyawan.</div>
              </div>
              <div class="mt-3">
                <button type="submit" name="update" class="btn btn-warning text-white w-100">simpan perubahan</button>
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