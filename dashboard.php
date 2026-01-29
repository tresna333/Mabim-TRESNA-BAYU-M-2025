<?php
session_start();
if (!isset($_SESSION['login'])){
    header("location: index.php")
    exit;
}
echo "Selamat Berhasil Login<br>";
echo $_SESSION['session_usernamr'];
?>