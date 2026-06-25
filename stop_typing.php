<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['user'])) exit;

$me = $_SESSION['user'];

$conn->query("UPDATE users SET typing_to='' WHERE username='$me'");
?>