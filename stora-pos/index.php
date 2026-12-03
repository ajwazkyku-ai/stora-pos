<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="theme-color" content="#F8F7F4">
    <title>stora. — Retail Management</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="assets/style.css">
</head>

<body>

<div class="app">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <a class="brand" href="#" data-page="dashboard">
            <span class="brand-mark">s</span>
            <span>
                stora<span class="brand-dot">.</span>
                <small>RETAIL MANAGEMENT</small>
            </span>
        </a>

        <div class="nav-label">MENU UTAMA</div>

        <nav>
            <button class="nav-item active" data-page="dashboard">
                <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="3" width="8" height="8" rx="1"/>
                    <rect x="13" y="3" width="8" height="5" rx="1"/>
                    <rect x="13" y="10" width="8" height="11" rx="1"/>
                    <rect x="3" y="13" width="8" height="8" rx="1"/>
                </svg>
                <span class="nav-text">Dashboard</span>
            </button>

            <button class="nav-item" data-page="pos">
                <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <circle cx="9" cy="21" r="1"/>
                    <circle cx="19" cy="21" r="1"/>
                    <path d="M2 3h2l2.4 12.4a2 2 0 0 0 2 1.6h9.8a2 2 0 0 0 2-1.6L22 8H5"/>
                </svg>
                <span class="nav-text">Kasir & Penjualan POS</span>
                <em class="nav-chip">UTAMA</em>
            </button>

            <button class="nav-item" data-page="products">
                <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="m12 3 9 5-9 5-9-5 9-5Z"/>
                    <path d="m3 8 9 5 9-5"/>
                    <path d="M3 8v9l9 5 9-5V8"/>
                    <path d="M12 13v9"/>
                </svg>
                <span class="nav-text">Manajemen Produk</span>
            </button>

            <button class="nav-item" data-page="inventory">
                <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 7h18v14H3z"/>
                    <path d="M3 7l2-4h14l2 4"/>
                    <path d="M8 11v6M12 11v6M16 11v6"/>
                </svg>
                <span class="nav-text">Persediaan</span>
            </button>

            <button class="nav-item" data-page="movements">
                <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M7 7h14l-4-4"/>
                    <path d="M21 7l-4 4"/>
                    <path d="M17 17H3l4 4"/>
                    <path d="m3 17 4-4"/>
                </svg>
                <span class="nav-text">Pergerakan Stok</span>
            </button>

            <button class="nav-item" data-page="transactions">
                <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M6 2h9l5 5v15H6z"/>
                    <path d="M14 2v6h6M9 13h8M9 17h8"/>
                </svg>
                <span class="nav-text">Riwayat Transaksi</span>
            </button>

            <button class="nav-item" data-page="reports">
                <svg class="nav-icon" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M3 3v18h18"/>
                    <path d="M8 16v-5M13 16V6M18 16V9"/>
                </svg>
                <span class="nav-text">Laporan Penjualan</span>
            </button>
        </nav>


        <div class="sidebar-bottom">
            <div class="store-avatar">S</div>
            <div>
                <strong>Ainul Haqq</strong>
                <small>Store Manager</small>
            </div>
            <span class="more">•••</span>
        </div>

    </aside>

    <!-- MAIN CONTENT -->
    <main class="main">

        <!-- TOPBAR -->
        <header class="topbar">
            <div class="crumb">
                <span>POS System</span>
                <i>/</i>
                <strong id="pageCrumb">Dashboard</strong>
            </div>

            <div class="top-actions">
                <span class="date-label" id="todayLabel"></span>
                <button class="icon-button" title="Notifikasi">♧</button>
                <div class="profile-mini">A</div>
            </div>
        </header>

        <!-- DASHBOARD -->
        <section class="page active" id="page-dashboard">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">TOKO SEJAHTERA / REGISTER #01</div>

                    <h1 class="dashboard-title">
                        Dashboard
                    </h1>

                    <p class="muted">
                        Ringkasan aktivitas operasional toko hari ini.
                    </p>
                </div>

                <span class="tag live-tag">
                    ● Toko buka · Register #01
                </span>
            </div>

            <!-- METRICS -->
            <div class="metrics dashboard-metrics">

                <div class="metric">
                    <div class="metric-top">
                        <span>Total penjualan hari ini</span>
                        <span class="metric-icon gold">▣</span>
                    </div>
                    <strong id="salesToday">Rp 0</strong>
                    <small class="positive">↗ Ringkasan penjualan hari ini</small>
                </div>

                <div class="metric">
                    <div class="metric-top">
                        <span>Transaksi selesai</span>
                        <span class="metric-icon sand">▤</span>
                    </div>
                    <strong id="transactionCount">
                        0 <small class="metric-unit">Trx</small>
                    </strong>
                    <small class="positive">✓ Transaksi tercatat</small>
                </div>

                <div class="metric">
                    <div class="metric-top">
                        <span>Total produk aktif</span>
                        <span class="metric-icon green">▣</span>
                    </div>
                    <strong id="totalProducts">
                        0 <small class="metric-unit">SKU</small>
                    </strong>
                    <small id="categorySummary">Produk terdaftar</small>
                </div>

                <div class="metric">
                    <div class="metric-top">
                        <span>Peringatan stok menipis</span>
                        <span class="metric-icon red">△</span>
                    </div>
                    <strong class="danger-number" id="lowStock">
                        0 <small class="metric-unit">Produk</small>
                    </strong>
                    <small id="outStockSummary">Perlu pemeriksaan stok</small>
                </div>

            </div>

            <!-- DASHBOARD CHARTS -->
            <div class="dashboard-grid">

                <div class="panel sales-panel">

                    <div class="panel-head">
                        <div>
                            <h3>Grafik Penjualan & Tren Transaksi</h3>
                            <p>Performa penjualan dalam 7 hari terakhir</p>
                        </div>

                        <span class="tag">7 hari terakhir</span>
                    </div>

                    <div class="chart-wrap">
                        <div class="chart-y">
                            <span>Rp 3 jt</span>
                            <span>Rp 2 jt</span>
                            <span>Rp 1 jt</span>
                            <span>Rp 0</span>
                        </div>

                        <div class="chart" id="salesChart">
                            <div class="empty-chart">
                                Belum ada data penjualan.
                            </div>
                        </div>
                    </div>

                    <div class="chart-legend">
                        <span>
                            <i class="legend-dot gold-dot"></i>
                            Penjualan
                        </span>
                        <span>
                            <i class="legend-dot neutral-dot"></i>
                            Hari tanpa transaksi
                        </span>
                    </div>

                </div>

                <div class="panel payment-panel">

                    <div class="panel-head">
                        <div>
                            <h3>Metode Pembayaran</h3>
                            <p>Sebaran transaksi hari ini</p>
                        </div>

                        <span class="tag">Hari ini</span>
                    </div>

                    <div class="payment-visual">
                        <div class="donut" id="paymentDonut">
                            <div>
                                <strong id="paymentTotal">0</strong>
                                <small>Transaksi</small>
                            </div>
                        </div>
                    </div>

                    <div id="paymentLegend" class="payment-legend">
                        <div class="empty">
                            Belum ada transaksi hari ini.
                        </div>
                    </div>

                    <div class="reconcile">
                        ✓ Data pembayaran tersimpan otomatis
                    </div>

                </div>

            </div>

            <!-- LOWER DASHBOARD -->
            <div class="dashboard-grid lower-dashboard">

                <div class="panel table-panel">

                    <div class="panel-head">
                        <div>
                            <h3>Daftar Transaksi Terbaru</h3>
                            <p>Aktivitas penjualan terakhir</p>
                        </div>

                        <button class="text-button" data-go="transactions">
                            Lihat semua →
                        </button>
                    </div>

                    <div class="table-scroll">
                        <table>
                            <thead>
                                <tr>
                                    <th>ID TRANSAKSI</th>
                                    <th>WAKTU</th>
                                    <th>METODE</th>
                                    <th class="right">TOTAL (RP)</th>
                                    <th>STATUS</th>
                                </tr>
                            </thead>

                            <tbody id="recentTransactions">
                                <tr>
                                    <td colspan="5" class="empty">
                                        Belum ada transaksi.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                </div>

                <div class="panel best-panel">

                    <div class="panel-head">
                        <div>
                            <h3>Produk Terlaris</h3>
                            <p>Produk dengan jumlah penjualan tertinggi</p>
                        </div>

                        <button class="text-button" data-go="products">
                            Katalog →
                        </button>
                    </div>

                    <div id="bestProducts" class="best-list">
                        <div class="empty">
                            Belum ada data penjualan.
                        </div>
                    </div>

                </div>

            </div>

        </section>

        <!-- PRODUCTS -->
        <section class="page" id="page-products">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">KATALOG / MASTER DATA</div>
                    <h1>Produk</h1>
                    <p class="muted">Kelola katalog dan informasi produk toko.</p>
                </div>

                <button class="btn btn-primary" id="addProductBtn">
                    ＋ Tambah produk
                </button>
            </div>

            <div class="toolbar">

                <div class="search-box">
                    <span>⌕</span>
                    <input
                        id="productSearch"
                        placeholder="Cari nama produk, SKU, atau barcode..."
                    >
                </div>

                <select id="categoryFilter">
                    <option value="">Semua kategori</option>
                </select>

                <select id="stockFilter">
                    <option value="">Semua stok</option>
                    <option value="low">Stok menipis</option>
                    <option value="out">Stok habis</option>
                </select>

            </div>

            <div class="panel table-panel">

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>PRODUK</th>
                                <th>SKU</th>
                                <th>KATEGORI</th>
                                <th>HARGA JUAL</th>
                                <th>STOK</th>
                                <th>STATUS</th>
                                <th></th>
                            </tr>
                        </thead>

                        <tbody id="productRows">
                            <tr>
                                <td colspan="7" class="empty">
                                    Memuat produk...
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="table-foot">
                    <span id="productCount">0 produk</span>
                    <span>Data inventori toko</span>
                </div>

            </div>

        </section>

        <!-- INVENTORY -->
        <section class="page" id="page-inventory">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">OPERASIONAL / INVENTORY</div>
                    <h1>Persediaan</h1>
                    <p class="muted">
                        Catat barang masuk, keluar, dan penyesuaian stok.
                    </p>
                </div>

                <button class="btn btn-primary" id="stockActionBtn">
                    ＋ Perbarui stok
                </button>
            </div>

            <div class="metrics compact">

                <div class="metric">
                    <span>Nilai persediaan</span>
                    <strong id="inventoryValue">Rp 0</strong>
                    <small>Berdasarkan harga modal</small>
                </div>

                <div class="metric">
                    <span>Stok menipis</span>
                    <strong id="inventoryLow">0</strong>
                    <small>Di bawah batas minimum</small>
                </div>

                <div class="metric">
                    <span>Stok habis</span>
                    <strong id="inventoryOut">0</strong>
                    <small>Perlu restock</small>
                </div>

            </div>

            <div class="panel table-panel">

                <div class="panel-head">
                    <div>
                        <h3>Kondisi persediaan</h3>
                        <p>Jumlah stok saat ini per produk</p>
                    </div>
                </div>

                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>PRODUK</th>
                                <th>SKU</th>
                                <th>STOK SAAT INI</th>
                                <th>STOK MINIMUM</th>
                                <th>STATUS</th>
                            </tr>
                        </thead>

                        <tbody id="inventoryRows"></tbody>
                    </table>
                </div>

            </div>

        </section>

        <!-- POS -->
        <section class="page" id="page-pos">

    <div class="page-heading">
        <div>
            <div class="eyebrow">OPERASIONAL / POINT OF SALE</div>
            <h1>Kasir</h1>
            <p class="muted">
                Pilih produk dan selesaikan transaksi pelanggan.
            </p>
        </div>

        <span class="tag live-tag">● Kasir aktif</span>
    </div>

    <div class="pos-layout">

        <!-- AREA KATALOG PRODUK -->
        <div class="pos-products">

            <!-- PENCARIAN -->
            <div class="pos-toolbar">

                <div class="search-box pos-search">
                    <span>⌕</span>
                    <input
                        id="posSearch"
                        type="search"
                        placeholder="Cari produk atau scan barcode..."
                    >
                </div>

                <span class="pos-register-status">
                    <span class="register-dot"></span>
                    Register #01 aktif
                </span>

            </div>

            <!-- KATEGORI -->
            <div class="pos-category-list" id="posCategoryList">

                <button
                    class="pos-category active"
                    type="button"
                    data-category="all"
                >
                    Semua produk
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Sembako"
                >
                    Sembako
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Minuman"
                >
                    Minuman
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Makanan & Camilan"
                >
                    Makanan & Camilan
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Telur & Protein"
                >
                    Telur & Protein
                </button>

                <button
                    class="pos-category"
                    type="button"
                    data-category="Susu & Olahan"
                >
                    Susu & Olahan
                </button>

            </div>

            <!-- INFORMASI KATALOG -->
            <div class="pos-catalog-heading">
                <div>
                    <h3>Katalog produk</h3>
                    <p>Pilih produk untuk memasukkannya ke keranjang.</p>
                </div>

                <span id="posProductCount">0 produk</span>
            </div>

            <!-- GRID PRODUK -->
            <div id="posProductGrid" class="product-grid">

                <div class="pos-loading">
                    Memuat katalog produk...
                </div>

            </div>

        </div>

        <!-- PANEL KERANJANG -->
        <aside class="cart-panel">

            <div class="cart-title">
                <div>
                    <div class="eyebrow">ACTIVE CHECKOUT</div>
                    <h3>Keranjang belanja</h3>
                    <p id="cartCount">0 item</p>
                </div>

                <button
                    class="text-button"
                    id="clearCart"
                    type="button"
                >
                    Kosongkan
                </button>
            </div>

            <!-- ITEM KERANJANG -->
            <div id="cartItems" class="cart-items">

                <div class="cart-empty">
                    Keranjang masih kosong.
                    <br>
                    <small>
                        Pilih produk untuk memulai transaksi.
                    </small>
                </div>

            </div>

            <!-- RINGKASAN PEMBAYARAN -->
            <div class="cart-summary">

                <div>
                    <span>Subtotal</span>
                    <strong id="cartSubtotal">Rp 0</strong>
                </div>

                <div>
                    <span>Diskon (Rp)</span>
                    <input
                        id="discountInput"
                        type="number"
                        min="0"
                        value="0"
                    >
                </div>

                <div class="grand-total">
                    <span>Total pembayaran</span>
                    <strong id="cartTotal">Rp 0</strong>
                </div>

                <label>
                    Metode pembayaran

                    <select id="paymentMethod">
                        <option>Tunai</option>
                        <option>QRIS</option>
                        <option>Transfer Bank</option>
                        <option>Kartu Debit</option>
                    </select>
                </label>

                <label id="paidField">
                    Uang diterima

                    <input
                        id="paidInput"
                        type="number"
                        min="0"
                        placeholder="Masukkan nominal"
                    >
                </label>

                <div class="change-line" id="changeLine">
                    <span>Kembalian</span>
                    <strong id="changeAmount">Rp 0</strong>
                </div>

                <button
                    class="btn btn-primary pay-button"
                    id="payButton"
                    type="button"
                >
                    Proses pembayaran →
                </button>

            </div>

        </aside>

    </div>

      </section>


        <!-- STOCK MOVEMENTS -->
        <section class="page" id="page-movements">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">OPERASIONAL / STOCK LOG</div>
                    <h1>Pergerakan stok</h1>
                    <p class="muted">
                        Riwayat perubahan persediaan produk.
                    </p>
                </div>

                <button class="btn btn-primary" data-go="inventory">
                    ＋ Catat pergerakan
                </button>
            </div>

            <div class="panel table-panel">
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>WAKTU</th>
                                <th>PRODUK</th>
                                <th>SKU</th>
                                <th>JENIS</th>
                                <th>JUMLAH</th>
                                <th>CATATAN</th>
                            </tr>
                        </thead>

                        <tbody id="movementRows"></tbody>
                    </table>
                </div>
            </div>

        </section>

        <!-- TRANSACTIONS -->
        <section class="page" id="page-transactions">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">OPERASIONAL / SALES</div>
                    <h1>Transaksi</h1>
                    <p class="muted">
                        Daftar transaksi penjualan yang tercatat.
                    </p>
                </div>

                <button class="btn btn-primary" data-go="pos">
                    ＋ Transaksi baru
                </button>
            </div>

            <div class="panel table-panel">
                <div class="table-scroll">
                    <table>
                        <thead>
                            <tr>
                                <th>NO. INVOICE</th>
                                <th>TANGGAL</th>
                                <th>METODE</th>
                                <th class="right">TOTAL</th>
                                <th class="right">DIBAYAR</th>
                                <th class="right">KEMBALIAN</th>
                            </tr>
                        </thead>

                        <tbody id="transactionRows"></tbody>
                    </table>
                </div>
            </div>

        </section>

        <!-- REPORTS -->
        <section class="page" id="page-reports">

            <div class="page-heading">
                <div>
                    <div class="eyebrow">INSIGHTS / BUSINESS</div>
                    <h1>Laporan</h1>
                    <p class="muted">
                        Ringkasan performa penjualan toko.
                    </p>
                </div>

                <button class="btn btn-secondary" onclick="window.print()">
                    Cetak laporan
                </button>
            </div>

            <div class="panel report-panel">
                <h3>Penjualan 7 hari terakhir</h3>
                <p class="muted">
                    Laporan berdasarkan transaksi yang tersimpan di database.
                </p>

                <div id="reportContent" class="report-content">
                    Belum ada data laporan.
                </div>
            </div>

        </section>

    </main>

</div>

<!-- PRODUCT MODAL -->
<div class="modal-backdrop" id="productModal">

    <form class="modal" id="productForm">

        <div class="modal-head">
            <div>
                <div class="eyebrow">MASTER DATA</div>
                <h2 id="productModalTitle">Tambah produk</h2>
            </div>

            <button type="button" class="close-btn" data-close="productModal">
                ×
            </button>
        </div>

        <input type="hidden" id="pId">

        <div class="form-grid">

            <label>
                Nama produk *
                <input id="pName" required maxlength="160">
            </label>

            <label>
                SKU *
                <input id="pSku" required maxlength="40">
            </label>

            <label>
                Barcode
                <input id="pBarcode">
            </label>

            <label>
                Kategori
                <select id="pCategory"></select>
            </label>

            <label>
                Harga modal (Rp) *
                <input id="pCost" type="number" min="0" required>
            </label>

            <label>
                Harga jual (Rp) *
                <input id="pPrice" type="number" min="0" required>
            </label>

            <label>
                Stok awal *
                <input id="pStock" type="number" min="0" step="0.01" required>
            </label>

            <label>
                Satuan
                <select id="pUnit">
                    <option>pcs</option>
                    <option>kg</option>
                    <option>gram</option>
                    <option>liter</option>
                    <option>ml</option>
                    <option>botol</option>
                    <option>bungkus</option>
                    <option>kotak</option>
                    <option>tray</option>
                    <option>karung</option>
                </select>
            </label>

            <label>
                Stok minimum
                <input id="pMin" type="number" min="0" step="0.01" value="5">
            </label>

            <label>
                Tanggal kedaluwarsa
                <input id="pExpiry" type="date">
            </label>

            <label class="full">
                Pemasok
                <input id="pSupplier">
            </label>

            <label class="full">
              Foto produk
              <input
                  id="pImage"
                  type="file"
                  accept="image/jpeg,image/png,image/webp"
              >
              <small class="muted">
                  Format JPG, PNG, atau WEBP. Maksimal 3 MB.
              </small>
          </label>
        </div>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close="productModal">
                Batal
            </button>

            <button class="btn btn-primary" type="submit">
                Simpan produk
            </button>
        </div>

    </form>

</div>

<!-- STOCK MODAL -->
<div class="modal-backdrop" id="stockModal">

    <form class="modal small-modal" id="stockForm">

        <div class="modal-head">
            <div>
                <div class="eyebrow">INVENTORY CONTROL</div>
                <h2>Perbarui stok</h2>
            </div>

            <button type="button" class="close-btn" data-close="stockModal">
                ×
            </button>
        </div>

        <label>
            Produk
            <select id="stockProduct" required></select>
        </label>

        <label>
            Jenis pergerakan
            <select id="stockType">
                <option>Masuk</option>
                <option>Keluar</option>
                <option>Penyesuaian</option>
            </select>
        </label>

        <label>
            Jumlah
            <input id="stockQty" type="number" min="0.01" step="0.01" required>
        </label>

        <label>
            Catatan
            <input id="stockNote" placeholder="Contoh: Pembelian dari pemasok">
        </label>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" data-close="stockModal">
                Batal
            </button>

            <button class="btn btn-primary">
                Simpan perubahan
            </button>
        </div>

    </form>

</div>

<!-- CONFIRM POPUP -->
<div class="modal-backdrop" id="confirmModal" role="alertdialog" aria-modal="true" aria-labelledby="confirmTitle" aria-describedby="confirmMessage">

    <div class="modal confirm-modal">

        <div class="confirm-icon" aria-hidden="true">
            <svg viewBox="0 0 24 24">
                <path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/>
            </svg>
        </div>

        <h2 id="confirmTitle">Hapus produk?</h2>
        <p class="muted" id="confirmMessage"></p>

        <div class="modal-actions">
            <button type="button" class="btn btn-secondary" id="confirmCancel">Batal</button>
            <button type="button" class="btn btn-danger" id="confirmOk">Hapus</button>
        </div>

    </div>

</div>

<!-- RECEIPT POPUP -->
<div class="modal-backdrop" id="receiptModal" role="dialog" aria-modal="true" aria-labelledby="receiptTitle">

    <div class="modal receipt-modal">

        <div class="receipt-check" aria-hidden="true">
            <svg viewBox="0 0 24 24"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>
        </div>

        <h2 id="receiptTitle">Cetak struk berhasil</h2>
        <p class="muted receipt-sub">Transaksi sudah tersimpan dan stok diperbarui.</p>

        <dl class="receipt-list">
            <div><dt>No. invoice</dt><dd id="receiptInvoice">-</dd></div>
            <div><dt>Metode</dt><dd id="receiptMethod">-</dd></div>
            <div><dt>Total</dt><dd id="receiptTotal">-</dd></div>
            <div><dt>Dibayar</dt><dd id="receiptPaid">-</dd></div>
            <div class="receipt-change"><dt>Kembalian</dt><dd id="receiptChange">-</dd></div>
        </dl>

        <div class="modal-actions">
            <button type="button" class="btn btn-primary" id="receiptClose">Selesai</button>
        </div>

    </div>

</div>

<!-- TOAST NOTIFICATION -->
<div id="toast" class="toast"></div>

<!-- APPLICATION JAVASCRIPT -->
<script src="assets/app.js"></script>

</body>
</html>