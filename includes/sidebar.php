<aside id="sidebar">
  <div class="d-flex justify-content-between p-4">
    <div class="sidebar-logo">
      <a href="dashboard.php">
        <i class='bx bxs-shopping-bag-alt mr-2'></i>
        <span>Tokonline</span>
      </a>
    </div>
    <button type="button" class="toggle-btn border-0">
      <i id="icon" class='bx bxs-chevrons-right'></i>
    </button>
  </div>
  <ul class="sidebar-nav">
    <li class="sidebar-item">
      <a href="dashboard.php" class="sidebar-link">
        <i class='bx bxs-home'></i>
        <span>Home</span>
      </a>
    </li>
    <li class="sidebar-item">
      <a href="#" class="sidebar-link has-dropdown" data-bs-toggle="collapse" data-bs-target="#data" aria-expanded="false" aria-controls="data">
        <i class='bx bxs-data'></i>
        <span>Master Data</span>
      </a>

      <ul id="data" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
        <li class="sidebar-item">
          <a href="produk.php" class="sidebar-link">
            <i class="fas fa-box me-2"></i>
            <span>Produk</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="pelanggan.php" class="sidebar-link">
            <i class='fas fa-users me-2'></i>
            <span>Pelanggan</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="kategori.php" class="sidebar-link">
            <i class="fas fa-tags me-2"></i>
            <span>Kategori</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="gudang.php" class="sidebar-link">
            <i class='fas fa-warehouse me-2'></i>
            <span>Gudang</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="karyawan.php" class="sidebar-link">
            <i class='fas fa-user-tie me-2'></i>
            <span>Karyawan</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="pemasok.php" class="sidebar-link">
            <i class='fas fa-truck me-2'></i>
            <span>Pemasok</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="kurir.php" class="sidebar-link">
            <i class='fas fa-shipping-fast me-2'></i>
            <span>Kurir</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="md_pembayaran.php" class="sidebar-link">
            <i class='fas fa-credit-card me-2'></i>
            <span>Metode Pembayaran</span>
          </a>
        </li>
      </ul>
    </li>
    <li class="sidebar-item">
      <a href="#" class="sidebar-link has-dropdown" data-bs-toggle="collapse" data-bs-target="#transaksi" aria-expanded="false" aria-controls="transaksi">
        <i class='bx bx-transfer-alt'></i>
        <span>Transaksi</span>
      </a>

      <ul id="transaksi" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
        <li class="sidebar-item">
          <a href="pesanan.php" class="sidebar-link">
            <i class='bx bxs-package'></i>
            <span>Pesanan</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="detail_pesanan.php" class="sidebar-link">
            <i class='bx bxs-detail'></i>
            <span>Detail Pesanan</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="pembayaran.php" class="sidebar-link">
            <i class='bx bxs-credit-card'></i>
            <span>Pembayaran</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="pengiriman.php" class="sidebar-link">
            <i class='bx bxs-truck'></i>
            <span>Pengiriman</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="penerimaan_stok.php" class="sidebar-link">
            <i class='fas fas fa-dolly'></i>
            <span>Penerimaan Stok</span>
          </a>
        </li>
      </ul>
    </li>
    <li class="sidebar-item">
      <a href="#" class="sidebar-link has-dropdown" data-bs-toggle="collapse" data-bs-target="#laporan" aria-expanded="false" aria-controls="laporan">
        <i class='bx bxs-report'></i>
        <span>Laporan</span>
      </a>
      <ul id="laporan" class="sidebar-dropdown list-unstyled collapse" data-bs-parent="#sidebar">
        <li class="sidebar-item">
          <a href="laporan_penjualan.php" class="sidebar-link">
            <i class='bx bxs-file-export'></i>
            <span>Penjualan</span>
          </a>
        </li>
        <li class="sidebar-item">
          <a href="laporan_arus_kas_masuk.php" class="sidebar-link">
            <i class='bx bxs-file-import'></i>
            <span>Arus Kas Masuk</span>
          </a>
        </li>
      </ul>
    </li>
    <li class="sidebar-item sidebar-footer">
      <a href="#" class="sidebar-link">
        <i class='bx bx-log-out'></i>
        <span>Logout</span>
      </a>
    </li>
  </ul>
</aside>

<script>
  const hamburger = document.querySelector(".toggle-btn");
  const toggler = document.querySelector("#icon");

  hamburger.addEventListener("click", function() {
    document.querySelector("#sidebar").classList.toggle("expand");
    toggler.classList.toggle("bxs-chevrons-right");
    toggler.classList.toggle("bxs-chevrons-left");
  });
</script>