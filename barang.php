<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

/* =====================
   ROLE
===================== */
$role = $_SESSION['role'] ?? 'staff';

/* =====================
   UPDATE KATEGORI
===================== */
if (isset($_POST['update_kategori'])) {
    $id = $_POST['id_barang'];
    $kategori = $_POST['kategori'];

    mysqli_query($conn, "
        UPDATE barang 
        SET kategori='$kategori'
        WHERE id_barang='$id'
    ");
}

/* =====================
   DATA BARANG
===================== */
$data = mysqli_query($conn, "SELECT * FROM barang");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Barang JeWePe</title>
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

/* TABLE */
.table-dark-custom {
    width: 100%;
    margin-top: 20px;
    border-collapse: collapse;
}

.table-dark-custom th {
    background: rgb(20, 28, 60);
    padding: 12px;
}

.table-dark-custom td {
    padding: 12px;
    border-bottom: 1px solid rgba(255,255,255,0.1);
}

/* BUTTON */
.btn-edit {
    background: #2563eb;
    color: white;
    border: none;
    padding: 5px 10px;
    border-radius: 6px;
}

/* ROLE BADGE */
.role-badge {
    padding: 4px 8px;
    border-radius: 6px;
    font-size: 12px;
    margin-left: 10px;
    background: #2563eb;
}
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

<h3>Data Barang</h3>
<p>Daftar persediaan barang toko</p>

<table class="table-dark-custom">

<thead>
<tr>
    <th>Kode</th>
    <th>Nama Barang</th>
    <th>Kategori</th>
    <th>Stok</th>
    <th>Satuan</th>
    <th>Status</th>
    <th>Aksi</th>
</tr>
</thead>

<tbody>

<?php while ($row = mysqli_fetch_assoc($data)) { ?>

<?php
$status = ($row['stok'] > 0) ? "Tersedia" : "Tidak Tersedia";
$kategori = $row['kategori'] ?? '-';
?>

<tr>
    <td><?= $row['kode_barang']; ?></td>
    <td><?= $row['nama_barang']; ?></td>
    <td><?= $kategori ?></td>
    <td><?= $row['stok']; ?></td>
    <td><?= $row['satuan']; ?></td>
    <td><?= $status; ?></td>
    <td>
        <button class="btn-edit"
            data-bs-toggle="modal"
            data-bs-target="#kategori<?= $row['id_barang']; ?>">
            Edit Kategori
        </button>
    </td>
</tr>

<!-- MODAL -->
<div class="modal fade" id="kategori<?= $row['id_barang']; ?>">
<div class="modal-dialog">
<div class="modal-content text-dark">

<form method="POST">

<div class="modal-header">
    <h5>Edit Kategori</h5>
</div>

<div class="modal-body">

<input type="hidden" name="id_barang" value="<?= $row['id_barang']; ?>">

<input type="text" name="kategori" class="form-control"
value="<?= $kategori ?>" placeholder="Isi kategori">

</div>

<div class="modal-footer">
<button class="btn btn-primary" name="update_kategori">Simpan</button>
</div>

</form>

</div>
</div>
</div>

<?php } ?>

</tbody>

</table>

</div>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>