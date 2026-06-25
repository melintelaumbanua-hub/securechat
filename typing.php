<?php
include 'koneksi.php';
session_start();

if(!isset($_SESSION['user'])) exit;

$me = $_SESSION['user'];
$to = $_GET['to'] ?? '';

$conn->query("UPDATE users 
SET typing_to='$to', last_typing=NOW() 
WHERE username='$me'");
?>