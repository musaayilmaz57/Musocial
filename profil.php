<!DOCTYPE html>
<html lang="tr">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
<title>Musocial - Profil</title>
<link rel="stylesheet" href="style.css"> 
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body class="bg-light">

<div class="container-fluid">
 <div class="row min-vh-100">

<nav class="col-md-3 col-lg-2 bg-white border-end p-3 d-none d-md-block">
<div class="d-flex align-items-center">
<img src="img/logo.jpg" class="rounded-circle me-2" alt="" width="60" height="60" style="object-fit: cover;">
<h2 class="text-primary fw-bold mb-0">Musocial</h2>
</div>

<ul class="nav flex-column mt-4">
<li class="nav-item mb-2"><a href="index.php" class="nav-link text-dark"><i class="fa-regular fa-house"></i> Ana Sayfa</a></li>
 <li class="nav-item mb-2"><a href="kesfet.php" class="nav-link text-dark"><i class="fa-regular fa-compass"></i> Keşfet</a></li>
 <li class="nav-item mb-2"><a href="bildirimler.php" class="nav-link text-dark"><i class="fa-regular fa-bell"></i> Bildirimler</a></li>
<li class="nav-item mb-2"><a href="mesajlar.php" class="nav-link text-dark"> <i class="fa-regular fa-message"></i> Mesajlar</a></li>
<li class="nav-item mb-2"><a href="profil.php" class="nav-link text-primary fw-bold"><i class="fa-solid fa-user"></i> Profil</a></li>  <li class="nav-item mb-2"><a href="ayarlar.php" class="nav-link text-dark"><i class="fa-solid fa-gear"></i> Ayarlar</a></li>
</ul>
</nav>

<main class="col-md-6 col-lg-7 p-0 bg-white border-end"> 

<div class="p-3 border-bottom sticky-top bg-white">
<h5 class="mb-0 fw-bold">Musa Yılmaz <span class="text-muted small ms-2">(1 Gönderi)</span></h5>
 </div>

<div class="card border-0 rounded-0">
 <div style="height: 200px; background-color: #007bff; background-image: url('img/cover.jpg'); background-size: cover; background-position: center;">

</div>
 
 <div class="card-body pt-0">
 <div class="d-flex justify-content-between align-items-end">
 <img src="img/musa_post.png" class="rounded-circle border border-5 border-white" alt="Profil Fotoğrafı" width="120" height="120" style="object-fit: cover; margin-top: -60px;">

 <button class="btn btn-outline-primary btn-sm rounded-pill px-3 mb-2">
<i class="fa-solid fa-pen me-1"></i> Profili Düzenle
 </button>
 </div>

<h4 class="mt-2 mb-0 fw-bold">Musa Yılmaz</h4>
<p class="text-muted mb-2">@musayilmaz787</p>

<p class="lead small">Musocial kurucusu ve full-stack geliştirici. PHP, JS ve harika kullanıcı deneyimleri yaratmayı seviyorum. 🚀</p>

 <div class="d-flex text-muted small mb-3">
 <span class="me-3"><i class="fa-solid fa-location-dot me-1"></i> İstanbul, Türkiye</span>
<span class="me-3"><i class="fa-solid fa-calendar-days me-1"></i> Şubat 2024'ten Beri Musocial'da</span>
</div>

 <div class="d-flex mb-3">
 <a href="#" class="me-3 text-dark text-decoration-none">
 <span class="fw-bold">1.2K</span> <span class="text-muted">Takip Edilen</span>
 </a>
<a href="#" class="text-dark text-decoration-none">
<span class="fw-bold">8.5K</span> <span class="text-muted">Takipçi</span>
</a>
 </div>
</div>
</div>
<ul class="nav nav-tabs nav-fill" role="tablist">
<li class="nav-item" role="presentation">
<button class="nav-link active" id="gonderiler-tab" data-bs-toggle="tab" data-bs-target="#gonderiler" type="button" role="tab" aria-controls="gonderiler" aria-selected="true">Gönderiler</button>
</li>
<li class="nav-item" role="presentation">
<button class="nav-link" id="medya-tab" data-bs-toggle="tab" data-bs-target="#medya" type="button" role="tab" aria-controls="medya" aria-selected="false">Medya</button>
 </li>
<li class="nav-item" role="presentation">
 <button class="nav-link" id="begeniler-tab" data-bs-toggle="tab" data-bs-target="#begeniler" type="button" role="tab" aria-controls="begeniler" aria-selected="false">Beğeniler</button>
</li>
 </ul>

 <div class="tab-content">
 <div class="tab-pane fade show active" id="gonderiler" role="tabpanel" aria-labelledby="gonderiler-tab">
 <div class="p-3">
 <div class="card mb-3 border">
<div class="card-body">
 <div class="d-flex align-items-center mb-2">
 <img src="img/musa_post.png" class="rounded-circle me-2" alt="Profil Fotoğrafı" width="60" height="60" style="object-fit: cover;">
<h6 class="card-title mb-0">@musayilmaz787 <span class="text-muted small">· 1s</span></h6>
 </div>
 <p class="card-text mt-2">Bu Musocial'daki ilk gönderim! </p>
 <img src="img/musa1_post.png" class="img-fluid rounded mb-2" alt="" style="max-height: 500px; object-fit: cover;">
 <div class="d-flex justify-content-start gap-3 mt-2">
<button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-heart"></i> 140</button>
 <button class="btn btn-sm btn-outline-secondary"><i class="fa-regular fa-comment"></i> 32</button>
 </div>
 </div>
</div>
 
 <p class="text-center text-muted mt-4">Daha fazla gönderi yükle...</p>
 </div>
</div>

 <div class="tab-pane fade p-4 text-center" id="medya" role="tabpanel" aria-labelledby="medya-tab">
 <i class="fa-solid fa-image fa-3x text-muted mb-3"></i>
<p class="text-muted">Henüz hiç fotoğraf veya video paylaşmadınız.</p>
</div>

<div class="tab-pane fade p-4 text-center" id="begeniler" role="tabpanel" aria-labelledby="begeniler-tab">
 <i class="fa-solid fa-heart fa-3x text-danger mb-3"></i>
 <p class="text-muted">Beğendiğiniz gönderiler burada gösterilecektir.</p>
</div>
</div>

 </main>



 </div>
 </div>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>