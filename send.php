<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])) exit;

$sender = $_SESSION['user'];
$receiver = $_POST['to'] ?? '';
$msg = $_POST['msg'] ?? '';

if($receiver==""){
    header("Location: dashboard.php");
    exit;
}

//AES SETUP 
$key = bin2hex(random_bytes(16)); // 256bit key
$iv  = "1234567890123456";

// ENCRYPT TEXT 
$cipher = "";
if($msg!=""){
    $cipher = openssl_encrypt($msg,"AES-256-CBC",$key,0,$iv);
}

/* ================= FILE ENCRYPT ================= */
$file_name   = null;
$file_type   = null;
$file_cipher = null;

if(isset($_FILES['file']) && $_FILES['file']['size'] > 0){

    $fname = $_FILES['file']['name'];
    $tmp   = $_FILES['file']['tmp_name'];
    $type  = $_FILES['file']['type'];
    $size  = $_FILES['file']['size'];

    /* limit 20MB biar aman */
    if($size > 20000000){
        header("Location: chat.php?to=".$receiver);
        exit;
    }

    $data = file_get_contents($tmp);

    /* encrypt binary file */
    $file_cipher = openssl_encrypt($data,"AES-256-CBC",$key,0,$iv);

    $file_name = $fname;
    $file_type = $type;
}

/* ================= SIMPAN DB ================= */
$conn->query("INSERT INTO messages 
(sender,receiver,plaintext,ciphertext,aes_key,file_name,file_type,file_cipher,is_delivered,is_read,created_at)
VALUES
('$sender','$receiver','$msg','$cipher','$key','$file_name','$file_type','$file_cipher',1,0,NOW())");

/* ================= BALIK KE CHAT ================= */
header("Location: chat.php?to=".$receiver);
exit;
?>