<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

/* =========================
   FILTER INPUT
========================= */
$tgl_awal = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';
$bulan = $_GET['bulan'] ?? '';
$tahun = $_GET['tahun'] ?? '';

/* =========================
   WHERE CONDITION
========================= */
$where_masuk = "1";
$where_keluar = "1";

/* FILTER TANGGAL RANGE */
if (!empty($tgl_awal) && !empty($tgl_akhir)) {
    $where_masuk .= " AND DATE(tanggal_masuk) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
    $where_keluar .= " AND DATE(tanggal_keluar) BETWEEN '$tgl_awal' AND '$tgl_akhir'";
}

/* FILTER BULAN */
if (!empty($bulan)) {
    $where_masuk .= " AND MONTH(tanggal_masuk) = '$bulan'";
    $where_keluar .= " AND MONTH(tanggal_keluar) = '$bulan'";
}

/* FILTER TAHUN */
if (!empty($tahun)) {
    $where_masuk .= " AND YEAR(tanggal_masuk) = '$tahun'";
    $where_keluar .= " AND YEAR(tanggal_keluar) = '$tahun'";
}

/* =========================
   QUERY
========================= */
$masuk = mysqli_query($conn,"
SELECT b.nama_barang, bm.jumlah_masuk, bm.tanggal_masuk
FROM barang_masuk bm
JOIN barang b ON bm.id_barang = b.id_barang
WHERE $where_masuk
ORDER BY bm.id_masuk DESC
");

$keluar = mysqli_query($conn,"
SELECT b.nama_barang, bk.jumlah_keluar, bk.tanggal_keluar
FROM barang_keluar bk
JOIN barang b ON bk.id_barang = b.id_barang
WHERE $where_keluar
ORDER BY bk.id_keluar DESC
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Laporan Inventory JeWePe</title>

<style>
body {
    margin:0;
    background: rgb(13,19,40);
    color:white;
    font-family: Arial;
}

.container {
    display:flex;
    height:100vh;
}

/* SIDEBAR (TETAP) */
.hm-admin-sidebar {
    width:240px;
    background: rgb(10,14,30);
    padding:25px 20px;
    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.hm-sidebar-title {
    text-align:center;
    font-size:18px;
    font-weight:bold;
    margin-bottom:20px;
}

.hm-sidebar-menu {
    list-style:none;
    padding:0;
}

.hm-sidebar-menu li {
    margin:12px 0;
}

.hm-sidebar-menu a {
    text-decoration:none;
    color:#cbd5e1;
    padding:8px 10px;
    display:block;
    border-radius:8px;
}

.hm-sidebar-menu a:hover {
    background: rgb(30,41,59);
    color:white;
}

.hm-logout-button {
    width:100%;
    background:#1f2937;
    border:none;
    padding:10px;
    border-radius:8px;
    color:white;
}

/* CONTENT */
.content {
    flex:1;
    padding:20px;
    overflow:auto;
}

.card {
    background: rgb(20,28,60);
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

/* INPUT */
input, select {
    padding:6px;
    border-radius:5px;
    border:none;
    margin-right:5px;
}

/* BUTTON */
.btn {
    padding:8px 12px;
    background:#2563eb;
    color:white;
    border-radius:6px;
    border:none;
    cursor:pointer;
    margin-right:5px;
}

.btn-print {
    background:#10b981;
    float:right;
}

.btn-excel {
    background:#f59e0b;
}

/* TABLE */
table {
    width:100%;
    border-collapse:collapse;
}

th {
    background: rgb(20,28,60);
    padding:10px;
    text-align:left;
}

td {
    padding:10px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

/* PRINT */
@media print {
    .hm-admin-sidebar,
    .btn,
    input,
    select {
        display:none !important;
    }

    body {
        background:white;
        color:black;
    }

    .card {
        background:white;
        color:black;
        border:1px solid #ddd;
    }
}
</style>

</head>

<body>

<div class="container">

<!-- SIDEBAR (TETAP) -->
<div class="hm-admin-sidebar">
    <div>
        <div class="hm-sidebar-title">JEWEPE INVENTORY</div>

        <ul class="hm-sidebar-menu">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="barang.php">📦 Data Barang</a></li>
            <li><a href="barang_masuk.php">➕ Barang Masuk</a></li>
            <li><a href="barang_keluar.php">➖ Barang Keluar</a></li>
            <li><a href="user.php">👤 User</a></li>
            <li><a href="laporan.php">📑 Laporan</a></li>
        </ul>
    </div>

    <a href="logout.php">
        <button class="hm-logout-button">Logout</button>
    </a>
</div>

<!-- CONTENT -->
<div class="content">

<h2>Laporan Inventory JeWePe</h2>
<p><?= date('d-m-Y') ?></p>

<!-- FILTER BARU -->
<div class="card">

<form method="GET">

<!-- TANGGAL -->
<input type="date" name="tgl_awal">
<input type="date" name="tgl_akhir">

<!-- BULAN -->
<select name="bulan">
    <option value="">Bulan</option>
    <option value="1">Januari</option>
    <option value="2">Februari</option>
    <option value="3">Maret</option>
    <option value="4">April</option>
    <option value="5">Mei</option>
    <option value="6">Juni</option>
    <option value="7">Juli</option>
    <option value="8">Agustus</option>
    <option value="9">September</option>
    <option value="10">Oktober</option>
    <option value="11">November</option>
    <option value="12">Desember</option>
</select>

<!-- TAHUN -->
<select name="tahun">
    <option value="">Tahun</option>
    <option>2024</option>
    <option>2025</option>
    <option>2026</option>
</select>

<button class="btn" type="submit">Filter</button>

<button type="button" onclick="window.print()" class="btn btn-print">
    Cetak PDF
</button>

<button type="button" onclick="exportExcel()" class="btn btn-excel">
    Export Excel
</button>

</form>

</div>

<!-- BARANG MASUK -->
<div class="card">
<h3>Barang Masuk</h3>

<table>
<tr>
    <th>Barang</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>

<?php while($r = mysqli_fetch_assoc($masuk)) { ?>
<tr>
    <td><?= $r['nama_barang']; ?></td>
    <td><?= $r['jumlah_masuk']; ?></td>
    <td><?= $r['tanggal_masuk']; ?></td>
</tr>
<?php } ?>

</table>
</div>

<!-- BARANG KELUAR -->
<div class="card">
<h3>Barang Keluar</h3>

<table>
<tr>
    <th>Barang</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>

<?php while($r = mysqli_fetch_assoc($keluar)) { ?>
<tr>
    <td><?= $r['nama_barang']; ?></td>
    <td><?= $r['jumlah_keluar']; ?></td>
    <td><?= $r['tanggal_keluar']; ?></td>
</tr>
<?php } ?>

</table>
</div>

</div>
</div>

<script>
function exportExcel(){
    let html = document.querySelector(".content").innerHTML;
    let blob = new Blob([html], {type:"application/vnd.ms-excel"});
    let url = URL.createObjectURL(blob);

    let a = document.createElement("a");
    a.href = url;
    a.download = "laporan.xls";
    a.click();
}
</script>

</body>
</html>