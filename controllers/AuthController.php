<?php
session_start();

require_once "../models/User.php";

$user = new User();

if (isset($_POST['register'])) {

    $nama     = $_POST['nama'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($user->register($nama, $username, $password)) {
        header("Location: ../views/auth/login.php?success=1");
    } else {
        header("Location: ../views/auth/register.php?error=1");
    }
}

if (isset($_POST['login'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $result = $user->login($username);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        if (password_verify($password, $row['password'])) {
            $_SESSION['login'] = true;
            $_SESSION['id_user'] = $row['id_user'];
            $_SESSION['nama'] = $row['nama'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['role'] = $row['role'];
            header("Location: ../views/dashboard.php");
        } else {
            header("Location: ../views/auth/login.php?error=1");
        }
    } else {
        header("Location: ../views/auth/login.php?error=1");
    }
}