<?php
session_start();
if (isset($_SESSION['login'])) {
    header("Location: ../dashboard.php");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card shadow">
<div class="card-header text-center">
<h3>LOGIN</h3>
</div>
<div class="card-body">
<?php if(isset($_GET['success'])){ ?>
<div class="alert alert-success">
Registrasi berhasil.
</div>
<?php } ?>
<?php if(isset($_GET['error'])){ ?>
<div class="alert alert-danger">
Username / Password salah.
</div>
<?php } ?>
<form action="../../controllers/AuthController.php" method="POST">
<div class="mb-3">
<label>Username</label>
<input
type="text"
name="username"
class="form-control"
required>
</div>
<div class="mb-3">
<label>Password</label>
<input
type="password"
name="password"
class="form-control"
required>
</div>
<button
class="btn btn-primary w-100"
name="login">
LOGIN
</button>
</form>
<hr>
<p class="text-center">
Belum punya akun?
<a href="register.php">
Register
</a>
</p>
</div>
</div>
</div>
</div>
</div>
</body>
</html>