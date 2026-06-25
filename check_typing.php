<?php
if(session_status() == PHP_SESSION_NONE){
    session_start();
}

include 'koneksi.php';

if(!isset($_SESSION['user'])) exit;

$me = $_SESSION['user'];
$u = $_GET['user'] ?? '';

if(!$u) exit;

/* ambil data user */
$d = $conn->query("SELECT * FROM users WHERE username='$u'")->fetch_assoc();

if(!$d) exit;

/* jika last_typing < 2 detik → tampil typing */
if($d['typing_to'] == $me && strtotime($d['last_typing']) > time()-2){
    echo "typing...";
}
?>