<?php
session_start();
include "koneksi.php";

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM admin WHERE username='$username'");
    $data = mysqli_fetch_assoc($query);

    if ($data) {
        if (password_verify($password, $data['password'])) {

            // =====================
            // SESSION LOGIN (FULL)
            // =====================
            $_SESSION['id_admin'] = $data['id_admin'];
            $_SESSION['nama_admin'] = $data['nama_admin'];
            $_SESSION['role'] = $data['role']; // ADMIN / STAFF

            header("Location: dashboard.php");
            exit;

        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login JeWePe Inventory</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
    body {
        background: rgb(13, 19, 40);
    }

    .left-panel {
        background: rgb(13, 19, 40);
        min-height: 100vh;
        color: white;
    }

    .login-card {
        background: #ffffff;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    }

    .right-img {
        width: 100%;
        height: 100vh;
        object-fit: cover;
        filter: brightness(0.85);
    }

    .navbar {
        background: rgb(11, 59, 43) !important;
    }

    .brand {
        font-weight: bold;
        font-size: 20px;
        color: #fff !important;
    }

    .footer {
        background: rgb(10, 14, 30);
        color: white;
        text-align: center;
        padding: 15px;
    }

    .social a {
        color: #ffffff;
        margin: 0 10px;
        text-decoration: none;
    }

    .social a:hover {
        color: #4da3ff;
    }

    .btn-danger {
        background: #1e3a8a;
        border: none;
    }

    .btn-danger:hover {
        background: #274bcc;
    }

    .text-danger {
        color: rgb(13, 19, 40) !important;
    }
    </style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar navbar-dark bg-dark px-3">
    <span class="navbar-brand brand">JEWEPE INVENTORY</span>
</nav>

<div class="container-fluid">
    <div class="row">

        <!-- LEFT SIDE -->
        <div class="col-md-6 left-panel d-flex align-items-center justify-content-center p-4">

            <div style="width:100%; max-width:400px;">

                <div class="login-card shadow">

                    <h3 class="text-center text-danger mb-3">
                        Login Admin
                    </h3>

                    <p class="text-center text-muted mb-3">
                        Sistem Inventory Toko Bangunan JeWePe
                    </p>

                    <?php if ($error != "") { ?>
                        <div class="alert alert-danger py-2 text-center">
                            <?= $error ?>
                        </div>
                    <?php } ?>

                    <form method="POST">

                        <div class="mb-3">
                            <label>Username</label>
                            <input type="text" name="username" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label>Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>

                        <button name="login" class="btn btn-danger w-100">
                            Masuk
                        </button>

                    </form>

                </div>

            </div>

        </div>

        <!-- RIGHT SIDE -->
        <div class="col-md-6 p-0 d-none d-md-block">
            <img src="images/logotb.jpg" class="right-img" alt="Inventory">
        </div>

    </div>
</div>

<!-- FOOTER -->
<div class="footer">
    <p>&copy; 2026 JEWEPE INVENTORY - Toko Bangunan</p>

    <div class="social">
        <a href="#">Facebook</a>
        <a href="#">Instagram</a>
        <a href="#">WhatsApp</a>
    </div>
</div>

</body>
</html>