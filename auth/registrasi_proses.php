<?php
include "../config/koneksi.php";

$nama     = $_POST['nama'];
$username = $_POST['username'];
$password = $_POST['password'];
$role     = $_POST['role'];

// hash password (WAJIB)
$password_hash = password_hash($password, PASSWORD_DEFAULT);

// cek username sudah ada atau belum
$cek = mysqli_query($conn, "SELECT * FROM user WHERE username='$username'");

if (mysqli_num_rows($cek) > 0) {
    echo "Username sudah digunakan";
    exit;
}

// simpan ke database
$query = mysqli_query($conn, "
    INSERT INTO user (nama, username, password, role)
    VALUES ('$nama', '$username', '$password_hash', '$role')
");

if ($query) {
    echo "Registrasi berhasil. <a href='login.php'>Login</a>";
} else {
    echo "Registrasi gagal";
}
