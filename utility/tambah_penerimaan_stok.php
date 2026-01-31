<?php
include("../config/koneksi.php");

// ambil data untuk dropdown
$pemasok_query = mysqli_query($koneksi, "SELECT id_pemasok, Nama_Pemasok FROM pemasok ORDER BY Nama_Pemasok ASC");
$produk_query  = mysqli_query($koneksi, "SELECT id_produk, Nama_Produk FROM produk ORDER BY Nama_Produk ASC");
$gudang_query  = mysqli_query($koneksi, "SELECT id_gudang, Nama_gudang FROM gudang ORDER BY Nama_gudang ASC");

// logika simpan data
if (isset($_POST['simpan'])) {
    $id_terima    = $_POST['id_terima'];
    $id_pemasok   = $_POST['id_pemasok'];
    $id_produk    = $_POST['id_produk'];
    $id_gudang    = $_POST['id_gudang'];
    $tgl_terima   = $_POST['tgl_terima'];
    $kuantitas    = $_POST['kuantitas_terima'];

    $insert = mysqli_query($koneksi, "INSERT INTO penerimaan_stok (id_terima, id_pemasok, id_produk, id_gudang, tgl_terima, kuantitas_terima) 
                                      VALUES ('$id_terima', '$id_pemasok', '$id_produk', '$id_gudang', '$tgl_terima', '$kuantitas')");

    if ($insert) {
        echo "<script>alert('stok berhasil diterima!'); window.location.href='../api/penerimaan_stok.php';</script>";
    } else {
        echo "<script>alert('gagal simpan: " . mysqli_error($koneksi) . "');</script>";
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
            <div class="col-lg-10">
              
              <div class="d-flex align-items-center mb-4">
                <a href="../api/penerimaan_stok.php" class="btn btn-outline-secondary btn-sm rounded-circle me-3">
                  <i class="fas fa-arrow-left"></i>
                </a>
                <h3 class="fw-bold mb-0">formulir penerimaan stok</h3>
              </div>

              <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4 p-md-5">
                  <form action="" method="POST">
                    <div class="row g-4">
                      
                      <div class="col-md-4">
                        <label class="form-label fw-semibold small text-uppercase">id transaksi</label>
                        <input type="text" name="id_terima" class="form-control bg-light" placeholder="contoh: TR51" required>
                      </div>

                      <div class="col-md-4">
                        <label class="form-label fw-semibold small text-uppercase">tanggal terima</label>
                        <input type="date" name="tgl_terima" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                      </div>

                      <div class="col-md-4">
                        <label class="form-label fw-semibold small text-uppercase">kuantitas (jumlah)</label>
                        <div class="input-group">
                          <input type="number" name="kuantitas_terima" class="form-control" placeholder="0" min="1" required>
                          <span class="input-group-text bg-white">item</span>
                        </div>
                      </div>

                      <hr class="my-4 opacity-25">

                      <div class="col-md-4">
                        <label class="form-label fw-semibold small text-uppercase text-primary">pemasok / supplier</label>
                        <select name="id_pemasok" class="form-select select2" required>
                          <option value="" disabled selected>-- pilih pemasok --</option>
                          <?php while($pk = mysqli_fetch_assoc($pemasok_query)): ?>
                            <option value="<?= $pk['id_pemasok']; ?>"><?= $pk['Nama_Pemasok']; ?> (<?= $pk['id_pemasok']; ?>)</option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-4">
                        <label class="form-label fw-semibold small text-uppercase text-primary">produk barang</label>
                        <select name="id_produk" class="form-select" required>
                          <option value="" disabled selected>-- pilih produk --</option>
                          <?php while($pr = mysqli_fetch_assoc($produk_query)): ?>
                            <option value="<?= $pr['id_produk']; ?>"><?= $pr['Nama_Produk']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                      <div class="col-md-4">
                        <label class="form-label fw-semibold small text-uppercase text-primary">lokasi gudang</label>
                        <select name="id_gudang" class="form-select" required>
                          <option value="" disabled selected>-- pilih gudang --</option>
                          <?php while($g = mysqli_fetch_assoc($gudang_query)): ?>
                            <option value="<?= $g['id_gudang']; ?>"><?= $g['Nama_gudang']; ?></option>
                          <?php endwhile; ?>
                        </select>
                      </div>

                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-5">
                      <button type="reset" class="btn btn-light px-4 border">reset form</button>
                      <button type="submit" name="simpan" class="btn btn-primary px-5 shadow-sm">
                        <i class="fas fa-save me-2"></i>simpan penerimaan
                      </button>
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