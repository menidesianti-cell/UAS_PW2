<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container mt-5">
<div class="row justify-content-center">
<div class="col-md-5">
<div class="card shadow">
<div class="card-header text-center">
<h3>REGISTER</h3>
</div>
<div class="card-body">
<?php if(isset($_GET['error'])){ ?>
<div class="alert alert-danger">
Registrasi gagal.
</div>
<?php } ?>
<form action="../../controllers/AuthController.php" method="POST">
<div class="mb-3">
<label>Nama</label>
<input
type="text"
name="nama"
class="form-control"
required>
</div>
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
class="btn btn-success w-100"
name="register">
REGISTER
</button>
</form>
<hr>
<p class="text-center">
<a href="login.php">
Sudah punya akun?
</a>
</p>
</div>
</div>
</div>
</div>
</div>
</body>
</html>