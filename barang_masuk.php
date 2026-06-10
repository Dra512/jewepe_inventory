<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

/* =====================
   ROLE USER
===================== */
$role = $_SESSION['role'] ?? 'staff';

/* =====================
   TAMBAH BARANG MASUK
===================== */
if (isset($_POST['simpan_masuk'])) {

    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah_masuk'];
    $tanggal = $_POST['tanggal_masuk'];

    mysqli_query($conn, "INSERT INTO barang_masuk (id_barang, jumlah_masuk, tanggal_masuk)
    VALUES ('$id_barang', '$jumlah', '$tanggal')");

    mysqli_query($conn, "UPDATE barang SET stok = stok + $jumlah WHERE id_barang='$id_barang'");

    header("Location: barang_masuk.php");
    exit;
}

/* =====================
   TAMBAH PRODUK BARU
===================== */
if (isset($_POST['tambah_produk'])) {

    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $satuan = $_POST['satuan'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "
        INSERT INTO barang (kode_barang, nama_barang, stok, satuan, kategori, status)
        VALUES ('$kode', '$nama', 0, '$satuan', '$kategori', 'Tidak Tersedia')
    ");

    header("Location: barang_masuk.php");
    exit;
}

/* =====================
   DATA
===================== */
$barang = mysqli_query($conn, "SELECT * FROM barang");

$data = mysqli_query($conn, "
SELECT bm.*, b.nama_barang 
FROM barang_masuk bm 
JOIN barang b ON bm.id_barang = b.id_barang
ORDER BY bm.id_masuk DESC
");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Barang Masuk JeWePe</title>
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
}

/* FORM */
.form-box {
    background: rgb(20, 28, 60);
    padding: 20px;
    border-radius: 12px;
}

/* BUTTON */
.btn-theme {
    background: #2563eb;
    color: white;
    border: none;
    padding: 8px 15px;
    border-radius: 8px;
}

/* TABLE */
.table-dark-custom {
    width: 100%;
    margin-top: 20px;
}

.table-dark-custom th {
    background: rgb(20, 28, 60);
    padding: 10px;
}

.table-dark-custom td {
    padding: 10px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* LINK */
.add-product {
    margin-top: 10px;
    display: inline-block;
    color: #38bdf8;
    cursor: pointer;
}
.add-product:hover {
    text-decoration: underline;
}
</style>

</head>

<body>

<div class="hm-admin-container">

<!-- SIDEBAR -->
<div class="hm-admin-sidebar">

    <div>
        <div class="hm-sidebar-title">JEWEPE INVENTORY</div>

        <ul class="hm-sidebar-menu">
            <li><a href="dashboard.php">📊 Dashboard</a></li>
            <li><a href="barang.php">📦 Data Barang</a></li>
            <li><a href="barang_masuk.php">➕ Barang Masuk</a></li>
            <li><a href="barang_keluar.php">➖ Barang Keluar</a></li>

            <!-- 🔐 ADMIN ONLY -->
            <?php if ($role == 'admin') { ?>
                <li><a href="user.php">👤 User</a></li>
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

<h3>Barang Masuk</h3>

<div class="form-box mt-3">

<form method="POST">

    <!-- SELECT BARANG -->
    <label>Pilih Barang</label>
    <select name="id_barang" class="form-control" required>
        <option value="">-- Pilih Barang --</option>
        <?php while($b = mysqli_fetch_assoc($barang)) { ?>
            <option value="<?= $b['id_barang']; ?>">
                <?= $b['nama_barang']; ?>
            </option>
        <?php } ?>
    </select>

    <!-- TAMBAH PRODUK -->
    <a class="add-product" data-bs-toggle="modal" data-bs-target="#modalTambah">
        + Tambah Produk Baru
    </a>

    <br><br>

    <input type="number" name="jumlah_masuk" class="form-control" placeholder="Jumlah" required>
    <br>
    <input type="date" name="tanggal_masuk" class="form-control" required>

    <br>

    <button name="simpan_masuk" class="btn-theme w-100">
        Simpan
    </button>

</form>

</div>

<!-- HISTORY -->
<table class="table-dark-custom">
<tr>
    <th>Barang</th>
    <th>Jumlah</th>
    <th>Tanggal</th>
</tr>

<?php while($r = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $r['nama_barang']; ?></td>
    <td><?= $r['jumlah_masuk']; ?></td>
    <td><?= $r['tanggal_masuk']; ?></td>
</tr>
<?php } ?>
</table>

</div>

</div>

<!-- MODAL -->
<div class="modal fade" id="modalTambah">
<div class="modal-dialog">
<div class="modal-content text-dark">

<form method="POST">

<div class="modal-header">
<h5>Tambah Produk Baru</h5>
</div>

<div class="modal-body">

<input type="text" name="kode_barang" class="form-control mb-2" placeholder="Kode Barang" required>

<input type="text" name="nama_barang" class="form-control mb-2" placeholder="Nama Barang" required>

<input type="text" name="satuan" class="form-control mb-2" placeholder="Satuan (pcs/sak/dus)" required>

<input type="text" name="kategori" class="form-control mb-2" placeholder="Kategori" required>

</div>

<div class="modal-footer">
<button type="submit" name="tambah_produk" class="btn btn-primary">
Simpan
</button>
</div>

</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>