<?php
$dir = "uploads/";
if (!is_dir($dir)) mkdir($dir, 0777, true);
$files = array_diff(scandir($dir), ['.', '..']);
?>

<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<title>ZLoader | Dosya Yükle</title>
<link rel="icon" href="images/download.ico">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>

#overlay {
  position: fixed;
  top: 0; left: 0;
  width: 100%; height: 100%;
  background: rgba(0,0,0,0.7);
  display: none;
  align-items: center;
  justify-content: center;
  z-index: 9999;
  color: white;
  text-align: center;
}
</style>
</head>

<body class="bg-light">


<div id="overlay">
  <div>
    <h4>Dosya Yükleniyor...</h4>
    <div class="progress mt-3" style="width:300px;">
      <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated"
           style="width:0%">0%</div>
    </div>
  </div>
</div>

<div class="container mt-5">


<div class="alert alert-info shadow">
<h5>📌 Bilgilendirme</h5>
<ul class="mb-0">
<li>Maksimum dosya boyutu: <b>0.99 GB</b></li>
<li>Yüklenen dosyalar herkese açıktır.</li>
<li>Bazı dosyalar tarayıcıda açılmaz → indirilir.</li>
<li>Lütfen zararlı içerik yüklemeyiniz.</li>
</ul>
</div>


<div class="card shadow p-4 mb-4">
<h3 class="text-center">Dosya Yükle</h3>

<form id="uploadForm" enctype="multipart/form-data">
<input type="file" name="file" class="form-control mb-3" required>
<button class="btn btn-primary w-100">Yükle</button>
</form>
</div>


<div class="card shadow p-4">
<h4>Yüklenen Dosyalar</h4>

<?php if (empty($files)) { ?>
<p>Henüz dosya yok.</p>
<?php } else { ?>

<ul class="list-group">
<?php foreach ($files as $f) { ?>
<li class="list-group-item d-flex justify-content-between align-items-center">

<a href="view.php?file=<?php echo urlencode($f); ?>" target="_blank">
<?php echo htmlspecialchars($f); ?>
</a>

<a class="btn btn-sm btn-success"
   href="download.php?file=<?php echo urlencode($f); ?>">
İndir
</a>

</li>
<?php } ?>
</ul>

<?php } ?>
</div>

</div>

<script>
const form = document.getElementById("uploadForm");
const overlay = document.getElementById("overlay");
const progressBar = document.getElementById("progressBar");

form.addEventListener("submit", function(e){
  e.preventDefault();

  const fileInput = form.querySelector('input[type="file"]');
  if (!fileInput.files.length) return;

  const formData = new FormData(form);
  const xhr = new XMLHttpRequest();

  overlay.style.display = "flex";
  progressBar.style.width = "0%";
  progressBar.innerText = "0%";

  xhr.open("POST", "upload.php", true);

  xhr.upload.onprogress = function(e){
    if (e.lengthComputable) {
      let percent = Math.round((e.loaded / e.total) * 100);
      progressBar.style.width = percent + "%";
      progressBar.innerText = percent + "%";
    }
  };

  xhr.onload = function(){
    if (xhr.status === 200) {
      progressBar.classList.remove("progress-bar-animated");
      progressBar.classList.add("bg-success");
      progressBar.innerText = "Yüklendi ✔";

      setTimeout(()=> location.reload(), 1000);
    } else {
      alert("Yükleme hatası");
      overlay.style.display = "none";
    }
  };

  xhr.send(formData);
});
</script>

</body>
</html>
