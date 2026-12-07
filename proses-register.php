<?php

include("config.php");

// cek apakah tombol daftar sudah diklik atau blum?
if(isset($_POST['submit'])){

    // ambil data dari formulir
    $nama = $_POST['fullname'];
    $email = $_POST['email'];
    $telp = $_POST['phone'];
    $nisn = $_POST['nisn'];
    $password = $_POST['password'];

    // buat query
    $sql = "INSERT INTO ppbd_smk_nusantara (nama, email, telp, nisn, password) VALUE ('$nama', '$email', '$telp', '$nisn', '$password')";
    $query = mysqli_query($db, $sql);

    // apakah query simpan berhasil?
    if( $query ) {
        // kalau berhasil alihkan ke halaman index.php dengan status=sukses
        header('Location: index.html?status=sukses');
    } else {
        // kalau gagal alihkan ke halaman indek.php dengan status=gagal
        header('Location: register.html?status=gagal');
    }


} else {
    die("Akses dilarang...");
}

?>