<?php
session_start();
include 'koneksi.php';

if(!isset($_SESSION['user'])) exit;

/* ===== FIX #1: CSRF CHECK ===== */
if(!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']){
    http_response_code(403);
    die("Invalid request");
}

$me  = $_SESSION['user'];
$to  = $_POST['to']  ?? '';
$msg = trim($_POST['msg'] ?? '');

if(empty($to)) exit;
if(empty($msg) && empty($_FILES['file']['name'])) exit;

/* ===== FIX #2: RANDOM IV PER PESAN ===== */
$aes_key = bin2hex(random_bytes(16)); // 32 char hex = 128-bit key
$iv      = substr(bin2hex(random_bytes(8)), 0, 16); // 16 char IV

$plaintext  = $msg;
$ciphertext = '';

if(!empty($msg)){
    $ciphertext = openssl_encrypt($msg, "AES-256-CBC", $aes_key, 0, $iv);
}

/* ===== FIX #3: SQL INJECTION → Prepared Statement ===== */
$file_cipher = null;
$file_type   = null;
$file_iv     = null;

/* FILE HANDLING */
if(!empty($_FILES['file']['name']) && $_FILES['file']['error'] === 0){
    $allowed = ['image/jpeg','image/png','image/gif','image/webp','video/mp4','video/webm'];
    $ftype   = $_FILES['file']['type'];

    if(!in_array($ftype, $allowed)){
        die("File type not allowed");
    }

    $maxSize = 10 * 1024 * 1024; // 10MB
    if($_FILES['file']['size'] > $maxSize){
        die("File too large");
    }

    $file_iv     = substr(bin2hex(random_bytes(8)), 0, 16);
    $fileData    = file_get_contents($_FILES['file']['tmp_name']);
    $file_cipher = openssl_encrypt($fileData, "AES-256-CBC", $aes_key, 0, $file_iv);
    $file_type   = $ftype;
}

/* INSERT dengan prepared statement */
$stmt = $conn->prepare(
    "INSERT INTO messages 
        (sender, receiver, plaintext, aes_key, iv, ciphertext, file_cipher, file_iv, file_type, is_delivered) 
     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 1)"
);
$stmt->bind_param(
    "sssssssss",
    $me, $to, $plaintext, $aes_key, $iv, $ciphertext,
    $file_cipher, $file_iv, $file_type
);
$stmt->execute();
$stmt->close();

header("Location: chat.php?to=" . urlencode($to));
exit;
?>
