<?php
session_start();
include("config.php");

if (isset($_POST['email'])) {
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $sql    = "SELECT * FROM ppbd_smk_nusantara WHERE email = '$email' AND password = '$password'";
    $query  = mysqli_query($db, $sql);
    $user   = mysqli_fetch_assoc($query);

    if ($user) {
        $_SESSION['email'] = $user['email'];
        $_SESSION['nama']  = $user['nama'];
        header('Location: index.html?status=sukses');
    } else {
        header('Location: login.html?status=gagal');
    }
} else {
    die("Akses dilarang...");
}
?>