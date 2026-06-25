<?php
session_start();
include "koneksi.php";

if(isset($_SESSION['user'])){
$me=$_SESSION['user'];

$conn->query("UPDATE users 
SET is_online=0, typing_to='' 
WHERE username='$me'");
}

session_destroy();
header("Location: login.php");
?>