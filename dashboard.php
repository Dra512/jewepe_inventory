<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

/* =====================
   ROLE SYSTEM
===================== */
$role = $_SESSION['role'] ?? 'staff';

/* =====================
   STATISTIK UTAMA
===================== */
$total_barang = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM barang"))['total'];

$stok_masuk = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_masuk) as total FROM barang_masuk"))['total'] ?? 0;
$stok_keluar = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(jumlah_keluar) as total FROM barang_keluar"))['total'] ?? 0;

$stok_rendah = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM barang WHERE stok < 10"))['total'];

/* =====================
   STOK DETAIL
===================== */
$barang_tertinggi = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT nama_barang, stok 
FROM barang 
ORDER BY stok DESC 
LIMIT 1
"));

$barang_terendah = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT nama_barang, stok 
FROM barang 
ORDER BY stok ASC 
LIMIT 1
"));

$nama_tertinggi = $barang_tertinggi['nama_barang'] ?? '-';
$stok_tertinggi = $barang_tertinggi['stok'] ?? 0;

$nama_terendah = $barang_terendah['nama_barang'] ?? '-';
$stok_terendah = $barang_terendah['stok'] ?? 0;

/* =====================
   FINAL BOSS FEATURE
===================== */
$barang_habis = mysqli_query($conn, "SELECT * FROM barang WHERE stok = 0");
$barang_menipis = mysqli_query($conn, "SELECT * FROM barang WHERE stok > 0 AND stok < 10");

$top_stok = mysqli_query($conn, "SELECT * FROM barang ORDER BY stok DESC LIMIT 5");
$low_stok = mysqli_query($conn, "SELECT * FROM barang ORDER BY stok ASC LIMIT 5");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard JeWePe Inventory</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin: 0;
    background: rgb(13, 19, 40);
    color: white;
}

.hm-admin-container {
    display: flex;
    height: 100vh;
}

/* SIDEBAR */
.hm-admin-sidebar {
    width: 240px;
    background: rgb(10, 14, 30);
    padding: 25px 20px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
}

.hm-sidebar-title {
    text-align: center;
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 20px;
}

.hm-sidebar-menu {
    list-style: none;
    padding: 0;
}

.hm-sidebar-menu li {
    margin: 12px 0;
}

.hm-sidebar-menu a {
    text-decoration: none;
    color: #cbd5e1;
    padding: 8px 10px;
    display: block;
    border-radius: 8px;
}

.hm-sidebar-menu a:hover {
    background: rgb(30, 41, 59);
    color: white;
}

.hm-logout-button {
    width:100%;
    background:#1f2937;
    border:none;
    padding:10px;
    border-radius:8px;
    color:white;
    cursor:pointer;
}

/* CONTENT */
.hm-admin-content {
    flex: 1;
    padding: 20px;
    overflow-y: auto;
}

/* CARD */
.card-box {
    padding: 20px;
    border-radius: 14px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    margin-bottom: 15px;
}

.card-box h2 {
    font-size: 32px;
    margin: 0;
    font-weight: bold;
}

.card-box h5 {
    font-size: 14px;
    opacity: 0.9;
}

.card-blue { background: linear-gradient(135deg, #1e3a8a, #2563eb); }
.card-green { background: linear-gradient(135deg, #065f46, #10b981); }
.card-orange { background: linear-gradient(135deg, #92400e, #f59e0b); }
.card-red { background: linear-gradient(135deg, #7f1d1d, #ef4444); }
.card-purple { background: linear-gradient(135deg, #4c1d95, #a855f7); }

.small-text {
    font-size: 13px;
    margin-top: 5px;
    opacity: 0.9;
    border-top: 1px solid rgba(255,255,255,0.1);
    padding-top: 5px;
}

/* ROLE BADGE */
.role-badge {
    display:inline-block;
    padding:5px 10px;
    border-radius:8px;
    font-size:12px;
    margin-left:10px;
}

.admin { background:#ef4444; }
.staff { background:#2563eb; }
</style>

</head>

<body>

<div class="hm-admin-container">

<!-- SIDEBAR -->
<div class="hm-admin-sidebar">

    <div>
        <div class="hm-sidebar-title">
            JEWEPE INVENTORY
        </div>

        <ul class="hm-sidebar-menu">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="barang.php">📦 Data Barang</a></li>
            <li><a href="barang_masuk.php">➕ Barang Masuk</a></li>
            <li><a href="barang_keluar.php">➖ Barang Keluar</a></li>

            <?php if ($role == 'admin') { ?>
                <li><a href="user.php">👤 User Management</a></li>
                <li><a href="laporan.php">📑 Laporan</a></li>
            <?php } ?>
        </ul>
    </div>

    <a href="logout.php">
        <button class="hm-logout-button">Logout</button>
    </a>

</div>

<!-- CONTENT -->
<div class="hm-admin-content">

<h3>
    Selamat Datang, <?= $_SESSION['nama_admin']; ?>
    <span class="role-badge <?= $role; ?>">
        <?= strtoupper($role); ?>
    </span>
</h3>

<p>Sistem Inventory Toko Bangunan JeWePe</p>

<!-- STATISTIK -->
<div class="row g-3 mt-2">

    <div class="col-md-3">
        <div class="card-box card-blue">
            <h5>Total Barang</h5>
            <h2><?= $total_barang ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box card-green">
            <h5>Stok Masuk</h5>
            <h2><?= $stok_masuk ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box card-orange">
            <h5>Stok Keluar</h5>
            <h2><?= $stok_keluar ?></h2>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card-box card-red">
            <h5>Stok Rendah</h5>
            <h2><?= $stok_rendah ?></h2>
        </div>
    </div>

</div>

<!-- FINAL BOSS -->
<div class="mt-4 card-box card-red">
    <h5>🚫 Barang Habis</h5>
    <?php while($r = mysqli_fetch_assoc($barang_habis)) { ?>
        <div class="small-text"><?= $r['nama_barang']; ?></div>
    <?php } ?>
</div>

<div class="mt-3 card-box card-orange">
    <h5>⚠ Barang Menipis</h5>
    <?php while($r = mysqli_fetch_assoc($barang_menipis)) { ?>
        <div class="small-text"><?= $r['nama_barang']; ?> - <?= $r['stok']; ?></div>
    <?php } ?>
</div>

<div class="mt-3 card-box card-blue">
    <h5>📈 Top 5 Stok Tertinggi</h5>
    <?php while($r = mysqli_fetch_assoc($top_stok)) { ?>
        <div class="small-text"><?= $r['nama_barang']; ?> - <?= $r['stok']; ?></div>
    <?php } ?>
</div>

<div class="mt-3 card-box card-purple">
    <h5>📉 Top 5 Stok Terendah</h5>
    <?php while($r = mysqli_fetch_assoc($low_stok)) { ?>
        <div class="small-text"><?= $r['nama_barang']; ?> - <?= $r['stok']; ?></div>
    <?php } ?>
</div>

</div>
</div>

</body>
</html>