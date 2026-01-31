<?php
include '../config/koneksi.php';

$query = "
    SELECT 'pesanan' as tipe, COUNT(*) as total FROM header_pesanan
    UNION
    SELECT 'produk', COUNT(*) as total FROM produk
    UNION
    SELECT 'pelanggan', COUNT(*) as total FROM pelanggan
    UNION
    SELECT 'pendapatan' as tipe, SUM(h.Total_Bayar) as total 
    FROM header_pesanan h
    JOIN status_pesanan s ON h.ID_Status = s.ID_Status
    WHERE s.Nama_Status NOT IN (
    'pembayaran gagal', 
    'dibatalkan oleh pelanggan', 
    'dibatalkan oleh penjual', 
    'pengembalian dana', 
    'menunggu pembayaran', 
    'barang dikembalikan'
);
";

$result = mysqli_query($koneksi, $query);
$data = [];
while ($row = mysqli_fetch_assoc($result)) {
  $data[$row['tipe']] = $row['total'] ?? $row['SUM(total_pembayaran)'] ?? 0;
}

$totalPesanan = $data['pesanan'] ?? 0;
$totalProduk = $data['produk'] ?? 0;
$totalPelanggan = $data['pelanggan'] ?? 0;
$totalPendapatan = $data['pendapatan'] ?? 0;


if (isset($_GET['fetch_realtime'])) {
  header('Content-Type: application/json');

  // query join 3 tabel tanpa kolom warna_badge
  $sql = "SELECT 
                h.id_pesanan, 
                p.nama, 
                h.Tanggal_Pesanan, 
                h.Total_Bayar, 
                s.Nama_Status
            FROM header_pesanan h
            JOIN pelanggan p ON h.id_pelanggan = p.id_pelanggan
            JOIN status_pesanan s ON h.id_status = s.id_status
            ORDER BY h.Tanggal_Pesanan DESC 
            LIMIT 5";

  $hasil = mysqli_query($koneksi, $sql);
  $data_json = [];

  while ($row = mysqli_fetch_assoc($hasil)) {
    $data_json[] = $row;
  }

  echo json_encode($data_json);
  exit;
}
?>




<!DOCTYPE html>
<html lang="id">

<?php include '../includes/header.php'; ?>

<body>
  <div class="wrapper">
    <?php include '../includes/sidebar.php'; ?>

    <div class="content">
      <?php include '../includes/navbar.php'; ?>
      
      <div class="main">
        

        <main class="container my-4">
          <div class="row mb-4">
            <div class="col-md-3 mb-3">
              <div class="card h-100 shadow-sm border-0 rounded-3 bg-primary-subtle text-center p-4">
                <div class="h6 text-muted mb-2">
                  <i class="fas fa-shopping-cart me-2 text-primary"></i>
                  <span>Total Pesanan</span>
                </div>
                <div class="display-4 fw-bold text-primary"><?php echo $totalPesanan; ?></div>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="card h-100 shadow-sm border-0 rounded-3 bg-success-subtle text-center p-4">
                <div class="h6 text-muted mb-2">
                  <i class="fas fa-box me-2 text-success"></i>
                  <span>Total Produk</span>
                </div>
                <div class="display-4 fw-bold text-success"><?php echo $totalProduk; ?></div>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="card h-100 shadow-sm border-0 rounded-3 bg-info-subtle text-center p-4">
                <div class="h6 text-muted mb-2">
                  <i class="fas fa-users me-2 text-info"></i>
                  <span>Total Pelanggan</span>
                </div>
                <div class="display-4 fw-bold text-info"><?php echo $totalPelanggan; ?></div>
              </div>
            </div>
            <div class="col-md-3 mb-3">
              <div class="card h-100 shadow-sm border-0 rounded-3 bg-warning-subtle text-center p-4">
                <div class="h6 text-muted mb-2">
                  <i class="fas fa-money-bill-wave me-2 text-warning"></i>
                  <span>Total Pendapatan</span>
                </div>
                <div class="mb-0">
                  <div class="h5 fw-normal text-warning">Rp</div>
                  <div class="h4 fw-bold text-warning"><?php echo number_format($totalPendapatan, 0, ',', '.'); ?></div>
                </div>
              </div>
            </div>
          </div>

          <section class="card p-3 mb-4">
            <h5>Pesanan Terbaru</h5>
            <div class="table-responsive">
              <table class="table table-hover">
                <thead class="table-light">
                  <table class="table table-hover">
                    <thead class="table-light">
                      <tr>
                        <th>No</th>
                        <th>ID</th>
                        <th>Pelanggan</th>
                        <th>Tanggal/Waktu</th>
                        <th>Total</th>
                        <th>Status</th>
                      </tr>
                    </thead>
                    <tbody id="isi-tabel-order">
                    </tbody>
                  </table>
              </table>
            </div>
          </section>
        </main>

      </div>

      <?php include '../includes/footer.php'; ?>
    </div>
  </div>
  <script>
    async function muatPesananTerbaru() {
      try {
        const response = await fetch('dashboard.php?fetch_realtime=1');

        // pastikan respon adalah json valid
        if (!response.ok) throw new Error("gagal mengambil data dari server");

        const dataPesanan = await response.json();

        const tbody = document.getElementById('isi-tabel-order');
        let html = '';

        const mappingWarna = {
          'selesai': 'bg-success',
          'telah diterima': 'bg-success',
          'pembayaran terkonfirmasi': 'bg-primary',
          'pesanan diproses': 'bg-warning text-dark',
          'sedang disiapkan': 'bg-warning text-dark',
          'menunggu pick-up kurir': 'bg-info text-dark',
          'dalam perjalanan': 'bg-info',
          'sedang diantar kurir': 'bg-info',
          'tiba di hub terdekat': 'bg-info',
          'menunggu pembayaran': 'bg-secondary',
          'pembayaran gagal': 'bg-danger',
          'dibatalkan oleh pelanggan': 'bg-danger',
          'dibatalkan oleh penjual': 'bg-danger',
          'barang dikembalikan': 'bg-dark',
          'pengembalian dana': 'bg-dark'
        };

        dataPesanan.forEach(row => {
          // ambil warna dari mapping, gunakan bg-secondary jika tidak terdaftar
          const warna = mappingWarna[row.Nama_Status] || 'bg-secondary';

          // susun baris tabel html
          html += `
                    <tr>
                        <td class="text-center">${dataPesanan.indexOf(row) + 1}</td>
                        <td>#${row.id_pesanan}</td>
                        <td>${row.nama}</td>
                        <td>${row.Tanggal_Pesanan}</td>
                        <td>Rp ${new Intl.NumberFormat('id-ID').format(row.Total_Bayar)}</td>
                        <td>
                            <span class="badge ${warna}">
                                ${row.Nama_Status}
                            </span>
                        </td>
                    </tr>`;
        });

        // perbarui isi body tabel secara instan
        tbody.innerHTML = html;

      } catch (error) {
        console.error("terjadi kesalahan:", error);
      }
    }

    // jalankan fungsi setiap 3000ms (3 detik)
    setInterval(muatPesananTerbaru, 3000);

    // panggil pertama kali saat halaman selesai dimuat agar tidak kosong
    document.addEventListener('DOMContentLoaded', muatPesananTerbaru);
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
</body>

</html>