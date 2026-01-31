<?php
include '../config/koneksi.php';

if (isset($_GET['id_produk'])) {
  $id = mysqli_real_escape_string($koneksi, $_GET['id_produk']);
  $query = mysqli_query($koneksi, "SELECT * FROM produk WHERE id_produk='$id'");
  $data = mysqli_fetch_assoc($query);

  // jika data tidak ditemukan
  if (!$data) {
    echo "<script>alert('data tidak ditemukan!'); window.location='produk.php';</script>";
  }
} else {
  header("Location: produk.php");
}

if (isset($_POST['update'])) {
  $nama   = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
  $harga  = mysqli_real_escape_string($koneksi, $_POST['harga']);
  $berat  = mysqli_real_escape_string($koneksi, $_POST['berat']);
  $stok   = mysqli_real_escape_string($koneksi, $_POST['stok']);
  $kat    = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);

  $sql = "UPDATE produk SET 
            Nama_Produk='$nama', 
            Harga='$harga', 
            Berat='$berat', 
            Stok_Awal='$stok', 
            id_kategori='$kat' 
            WHERE id_produk='$id'";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil diperbarui!'); window.location='../api/produk.php';</script>";
  } else {
    echo "error: " . mysqli_error($koneksi);
  }
}

$ambil_kategori = mysqli_query($koneksi, "SELECT * FROM kategori");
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
              <h4 class="mb-0">edit produk: <?php echo $data['id_produk']; ?></h4>
              <a href="../api/produk.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="mb-3">
                <label class="form-label">nama produk</label>
                <input type="text" name="nama_produk" class="form-control" value="<?php echo $data['Nama_Produk']; ?>" required>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">harga (rp)</label>
                  <input type="number" name="harga" class="form-control" value="<?php echo $data['Harga']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">berat (kg)</label>
                  <input type="text" name="berat" class="form-control" value="<?php echo $data['Berat']; ?>" required>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">stok awal</label>
                  <input type="number" name="stok" class="form-control" value="<?php echo $data['Stok_Awal']; ?>" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">kategori</label>
                  <select name="id_kategori" class="form-select" required>
                    <option value="">-- pilih kategori --</option>

                    <?php while ($k = mysqli_fetch_assoc($ambil_kategori)) { ?>
                      <option value="<?php echo $k['id_kategori']; ?>" <?php if ($k['id_kategori'] == $data['id_kategori']) echo 'selected'; ?>>
                        <?php echo $k['nama_kategori']; ?>
                      </option>
                    <?php } ?>

                  </select>
                </div>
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