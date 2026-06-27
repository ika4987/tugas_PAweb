<?php
session_start();
include 'koneksi.php';

$username = $_POST['username'];
$password = $_POST['password'];

$query = mysqli_query($koneksi,
"SELECT * FROM user WHERE username='$username' AND password='$password'");

if(mysqli_num_rows($query) > 0){
    $_SESSION['username'] = $username;
    header("Location: dashboard.php");
}else{
    echo "Username atau Password Salah!";

    $query = mysqli_query($koneksi,
"SELECT * FROM user WHERE username='$username' AND password='$password'");

echo mysqli_num_rows($query);
exit;
}
?>