<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['id_admin'])) {
    header("Location: login.php");
    exit;
}

/* =====================
   TAMBAH USER
===================== */
if (isset($_POST['tambah'])) {
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role'];

    mysqli_query($conn, "
        INSERT INTO admin (nama_admin, username, password, role)
        VALUES ('$nama_lengkap', '$username', '$password', '$role')
    ");
}

/* =====================
   UPDATE USER
===================== */
if (isset($_POST['update'])) {

    $id = $_POST['id_admin'];
    $nama_lengkap = $_POST['nama_lengkap'];
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    if (!empty($password)) {

        $password_hash = password_hash($password, PASSWORD_DEFAULT);

        mysqli_query($conn, "
            UPDATE admin
            SET nama_admin='$nama_lengkap',
                username='$username',
                password='$password_hash',
                role='$role'
            WHERE id_admin='$id'
        ");

    } else {

        mysqli_query($conn, "
            UPDATE admin
            SET nama_admin='$nama_lengkap',
                username='$username',
                role='$role'
            WHERE id_admin='$id'
        ");

    }
}

/* =====================
   DELETE USER
===================== */
if (isset($_GET['hapus'])) {
    $id = $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM admin WHERE id_admin='$id'");
}

$data = mysqli_query($conn, "SELECT * FROM admin");
?>

<!DOCTYPE html>
<html>
<head>
<title>Manajemen User</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
    margin:0;
    background: rgb(13,19,40);
    color:white;
    font-family: Arial;
}

.container-main {
    display:flex;
    height:100vh;
}

/* SIDEBAR */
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
    cursor:pointer;
}

/* CONTENT */
.content {
    flex:1;
    padding:20px;
    overflow:auto;
}

.card-box {
    background: rgb(20,28,60);
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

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

/* BUTTON */
.btn-edit {
    background:#2563eb;
    color:white;
    border:none;
    padding:5px 10px;
    border-radius:6px;
}

.btn-del {
    background:#ef4444;
    color:white;
    border:none;
    padding:5px 10px;
    border-radius:6px;
}

.btn-add {
    background:#10b981;
    color:white;
    border:none;
    padding:10px 15px;
    border-radius:8px;
    margin-top:10px;
}
</style>

</head>

<body>

<div class="container-main">

<!-- SIDEBAR -->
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

<h2>Manajemen User</h2>

<div class="card-box">

<table>

<tr>
    <th>Nama Lengkap</th>
    <th>Username</th>
    <th>Role</th>
    <th>Aksi</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)) { ?>
<tr>
    <td><?= $row['nama_admin']; ?></td>
    <td><?= $row['username']; ?></td>
    <td><?= $row['role']; ?></td>
    <td>

        <button class="btn-edit"
        data-bs-toggle="modal"
        data-bs-target="#edit<?= $row['id_admin']; ?>">
        Edit
        </button>

        <a href="?hapus=<?= $row['id_admin']; ?>"
           onclick="return confirm('Hapus user ini?')">
            <button class="btn-del">Hapus</button>
        </a>

    </td>
</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="edit<?= $row['id_admin']; ?>">
<div class="modal-dialog">
<div class="modal-content text-dark">

<form method="POST">

<div class="modal-header">
<h5>Edit User</h5>
</div>

<div class="modal-body">

    <input type="hidden" name="id_admin" value="<?= $row['id_admin']; ?>">

    <input type="text"
           name="nama_lengkap"
           class="form-control mb-2"
           value="<?= $row['nama_admin']; ?>"
           placeholder="Nama Lengkap"
           required>

    <input type="text"
           name="username"
           class="form-control mb-2"
           value="<?= $row['username']; ?>"
           placeholder="Username"
           required>

    <input type="password"
           name="password"
           class="form-control mb-2"
           placeholder="Password Baru (kosongkan jika tidak diganti)">

    <select name="role" class="form-control mb-2" required>
        <option value="admin" <?= ($row['role']=='admin') ? 'selected' : ''; ?>>
            Admin
        </option>

        <option value="staff" <?= ($row['role']=='staff') ? 'selected' : ''; ?>>
            Staff
        </option>
    </select>

</div>

<div class="modal-footer">
<button class="btn btn-primary" name="update">Simpan</button>
</div>

</form>

</div>
</div>
</div>

<?php } ?>

</table>

</div>

<!-- BUTTON TAMBAH -->
<button class="btn-add" data-bs-toggle="modal" data-bs-target="#tambahUser">
+ Tambah User
</button>

</div>

</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="tambahUser">
<div class="modal-dialog">
<div class="modal-content text-dark">

<form method="POST">

<div class="modal-header">
<h5>Tambah User</h5>
</div>

<div class="modal-body">

<input type="text" name="nama_lengkap" class="form-control mb-2" placeholder="Nama Lengkap" required>

<input type="text" name="username" class="form-control mb-2" placeholder="Username" required>

<input type="password" name="password" class="form-control mb-2" placeholder="Password" required>

<select name="role" class="form-control mb-2" required>
    <option value="admin">Admin</option>
    <option value="staff">Staff</option>
</select>

</div>

<div class="modal-footer">
<button class="btn btn-success" name="tambah">Tambah</button>
</div>

</form>

</div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>