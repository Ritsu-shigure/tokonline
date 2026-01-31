<?php
include '../config/koneksi.php';


if (isset($_POST['tambah'])) {
  // ambil input id_produk dari form
  $id_produk = mysqli_real_escape_string($koneksi, $_POST['id_karyawan']);
  $nama      = mysqli_real_escape_string($koneksi, $_POST['Nama_Karyawan']);
  $jabatan   = mysqli_real_escape_string($koneksi, $_POST['Jabatan']);
  $gaji      = mysqli_real_escape_string($koneksi, $_POST['Gaji']);
  $id_gudang = mysqli_real_escape_string($koneksi, $_POST['id_gudang']);

  // masukkan id_produk ke dalam query insert
  $sql = "INSERT INTO karyawan (id_karyawan, Nama_Karyawan, Jabatan, Gaji, id_gudang) 
            VALUES ('$id_produk', '$nama', '$jabatan', '$gaji', '$id_gudang')";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil ditambahkan!'); window.location='../api/karyawan.php';</script>";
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
              <h4 class="mb-0">tambah karyawan baru</h4>
              <a href="../api/karyawan.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="col-md-12 mb-3">
                <label class="form-label">id karyawan</label>
                <input type="text" name="id_karyawan" class="form-control" placeholder="contoh: kar16" required>
              </div>
              <div class="mb-3">
                <label class="form-label">nama karyawan</label>
                <input type="text" name="Nama_Karyawan" class="form-control" placeholder="masukkan nama karyawan" required>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">jabatan</label>
                  <input type="text" name="Jabatan" class="form-control" placeholder="masukkan jabatan karyawan" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">gaji</label>
                  <input type="number" name="Gaji" class="form-control" placeholder="masukkan gaji karyawan" required>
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
                <button type="submit" name="tambah" class="btn btn-warning text-white w-100">tambah produk</button>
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