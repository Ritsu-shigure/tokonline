<?php
include '../config/koneksi.php';


if (isset($_POST['tambah'])) {
  // ambil input id_produk dari form
  $id_produk = mysqli_real_escape_string($koneksi, $_POST['id_produk']);
  $nama      = mysqli_real_escape_string($koneksi, $_POST['nama_produk']);
  $harga     = mysqli_real_escape_string($koneksi, $_POST['harga']);
  $berat     = mysqli_real_escape_string($koneksi, $_POST['berat']);
  $stok      = mysqli_real_escape_string($koneksi, $_POST['stok']);
  $kat       = mysqli_real_escape_string($koneksi, $_POST['id_kategori']);

  // masukkan id_produk ke dalam query insert
  $sql = "INSERT INTO produk (id_produk, Nama_Produk, Harga, Berat, Stok_Awal, id_kategori) 
            VALUES ('$id_produk', '$nama', '$harga', '$berat', '$stok', '$kat')";

  if (mysqli_query($koneksi, $sql)) {
    echo "<script>alert('data berhasil ditambahkan!'); window.location='../api/produk.php';</script>";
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
              <h4 class="mb-0">tambah produk baru</h4>
              <a href="../api/produk.php" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left me-2"></i>
                <span>kembali</span>
              </a>
            </div>
            <hr>
            <form action="" method="POST">
              <div class="col-md-12 mb-3">
                <label class="form-label">id produk</label>
                <input type="text" name="id_produk" class="form-control" placeholder="contoh: PR16" required>
              </div>
              <div class="mb-3">
                <label class="form-label">nama produk</label>
                <input type="text" name="nama_produk" class="form-control" placeholder="masukkan nama produk" required>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">harga (rp)</label>
                  <input type="number" name="harga" class="form-control" placeholder="0" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">berat (kg)</label>
                  <input type="text" name="berat" class="form-control" placeholder="contoh: 0.5" required>
                </div>
              </div>
              <div class="row">
                <div class="col-md-6 mb-3">
                  <label class="form-label">stok awal</label>
                  <input type="number" name="stok" class="form-control" placeholder="0" required>
                </div>
                <div class="col-md-6 mb-3">
                  <label class="form-label">kategori</label>
                  <select name="id_kategori" class="form-select" required>
                    <option value="">-- pilih kategori --</option>
                    <?php while ($k = mysqli_fetch_assoc($ambil_kategori)) { ?>
                      <option value="<?php echo $k['id_kategori']; ?>">
                        <?php echo $k['nama_kategori']; ?>
                      </option>
                    <?php } ?>
                  </select>
                </div>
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