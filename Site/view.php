<?php
$file = $_GET['file'] ?? '';
$path = "uploads/" . $file;

if (!file_exists($path)) die("Dosya yok");

$ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<link rel="icon" href="images/download.ico">
<title><?php echo htmlspecialchars($file); ?></title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-dark text-white p-4">

<h4><?php echo htmlspecialchars($file); ?></h4>
<hr>

<?php


if (in_array($ext, ['jpg','jpeg','png','gif','webp','bmp'])) {
    echo "<img src='$path' class='img-fluid'>";


} elseif (in_array($ext, ['mp4','webm','ogg','mov'])) {
    echo "<video controls class='w-100'><source src='$path'></video>";

} elseif (in_array($ext, ['mp3','wav','ogg'])) {
    echo "<audio controls class='w-100'><source src='$path'></audio>";


} elseif ($ext == "pdf") {
    echo "<iframe src='$path' width='100%' height='800'></iframe>";


} elseif (in_array($ext, ['txt','log','json','xml','html','css','js','php','md','ini'])) {
    echo "<pre style='background:#111;padding:15px;'>";
    echo htmlspecialchars(file_get_contents($path));
    echo "</pre>";


} elseif (in_array($ext, ['doc','docx','xls','xlsx','ppt','pptx'])) {
    $url = urlencode("http://".$_SERVER['HTTP_HOST']."/".$path);
    echo "<iframe src='https://docs.google.com/gview?embedded=1&url=$url' width='100%' height='800'></iframe>";


} else {
    echo "<p>Tarayıcı bu dosyayı açamıyor.</p>";
    echo "<a class='btn btn-primary' href='$path' download>İndir</a>";
}
?>

</body>
</html>
