<?php
include("../config/koneksi.php");

// ambil data untuk dropdown agar input valid
$pesanan = mysqli_query($koneksi, "SELECT id_pesanan FROM header_pesanan ORDER BY id_pesanan DESC");
$produk  = mysqli_query($koneksi, "SELECT id_produk, Nama_Produk, Harga FROM produk ORDER BY Nama_Produk ASC");

// logika simpan data
if (isset($_POST['simpan'])) {
    $id_detail  = $_POST['id_detail'];
    $id_pesanan = $_POST['id_pesanan'];
    $id_produk  = $_POST['id_produk'];
    $kuantitas  = $_POST['kuantitas'];

    $insert = mysqli_query($koneksi, "INSERT INTO detail_pesanan (id_detail, id_pesanan, id_produk, kuantitas) 
                                      VALUES ('$id_detail', '$id_pesanan', '$id_produk', '$kuantitas')");

    if ($insert) {
        // pastikan path redirect benar sesuai folder anda (tadi ada bug path di file sebelumnya)
        echo "<script>
                alert('detail pesanan berhasil ditambahkan!');
                window.location.href='../api/detail_pesanan.php'; 
              </script>";
    } else {
        echo "<script>alert('gagal: " . mysqli_error($koneksi) . "');</script>";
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
            <div class="col-lg-7">
              
              <div class="d-flex align-items-center mb-4">
                <a href="../api/detail_pesanan.php" class="btn btn-outline-secondary btn-sm rounded-circle me-3">
                  <i class="fas fa-arrow-left"></i>
                </a>
                <h3 class="fw-bold mb-0">tambah detail produk</h3>
              </div>

              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                  <form action="" method="POST">
                    
                    <div class="row g-4">
                      <div class="col-md-12">
                        <label class="form-label fw-semibold">id detail pesanan</label>
                        <input type="text" name="id_detail" class="form-control" placeholder="contoh: DT195" required>
                        <small class="text-muted">masukkan kode unik untuk detail transaksi ini.</small>
                      </div>

                      <div class="col-md-12">
                        <label class="form-label fw-semibold">pilih id pesanan (header)</label>
                        <select name="id_pesanan" class="form-select" required>
                          <option value="" disabled selected>-- pilih id pesanan --</option>
                          <?php while($p = mysqli_fetch_assoc($pesanan)): ?>
                            <option value="<?= $p['id_pesanan']; ?>"><?= $p['id_pesanan']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-8">
                        <label class="form-label fw-semibold">pilih produk</label>
                        <select name="id_produk" class="form-select" required>
                          <option value="" disabled selected>-- pilih produk --</option>
                          <?php while($pr = mysqli_fetch_assoc($produk)): ?>
                            <option value="<?= $pr['id_produk']; ?>">
                                <?= $pr['Nama_Produk']; ?> (Rp <?= number_format($pr['Harga'], 0, ',', '.'); ?>)
                            </option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-4">
                        <label class="form-label fw-semibold">kuantitas</label>
                        <input type="number" name="kuantitas" class="form-control" min="1" value="1" required>
                      </div>
                    </div>

                    <hr class="my-4 text-muted">

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                      <button type="reset" class="btn btn-light px-4 border">reset</button>
                      <button type="submit" name="simpan" class="btn btn-primary px-5 shadow-sm">simpan detail</button>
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