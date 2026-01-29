<?php
session_start();
// Ambil data dari form
$_username = $_POST['username'];
$_password = $_POST['password'];
// Data login contoh (nanti bisa dari database)
$user_benar = "admin";
$pass_benar = "12345";
// Validasi
if(($username == $unser_benar && $password == $pass_benar)) {
    $_SESSION['login']= true;
    $_SESSION['username']= $username;
    header("location: dashboard.php");
    exit;
} else {
    echo "<script>
    alert('username/email atau password salah!');
    window.location='index.php';
    </script>";
}