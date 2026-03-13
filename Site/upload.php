<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$dir = "uploads/";
if (!is_dir($dir)) mkdir($dir, 0777, true);

if (!isset($_FILES['file'])) {
    die("Dosya gelmedi");
}

$file = $_FILES['file'];


if ($file['error'] !== UPLOAD_ERR_OK) {
    die("Upload hata kodu: " . $file['error']);
}


$maxSize = 2 * 1024 * 1024 * 1024; 

if ($file['size'] > $maxSize) {
    die("Dosya 2GB'den büyük olamaz");
}


$blocked = ['php','phtml','php3','php4','php5','phar','exe','sh','bat','cmd'];
$ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

if (in_array($ext, $blocked)) {
    die("Bu dosya türü yasak");
}


$name = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "_", $file['name']);
$path = $dir . $name;


if (move_uploaded_file($file['tmp_name'], $path)) {
    header("Location: index.php");
    exit;
} else {
    echo "Dosya taşınamadı (izin veya disk hatası)";
}
