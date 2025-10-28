<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Ayarlar - Musocial</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">
<div class="card shadow-sm">
  <div class="card-header bg-primary text-white">
    <h5 class="mb-0"><i class="fa-solid fa-gear me-2"></i>Hesap Ayarları</h5>
  </div>
  <div class="card-body">

    <!-- Profil Fotoğrafı -->
    <div class="mb-4 text-center">
<img src="https://via.placeholder.com/100" class="rounded-circle mb-2" alt="Profil Fotoğrafı" width="100" height="100">
<div>
  <input type="file" class="form-control w-auto d-inline-block" accept="image/*">
</div>
    </div>

    <!-- Kişisel Bilgiler -->
    <form>
<div class="mb-3">
  <label class="form-label">Ad Soyad</label>
  <input type="text" class="form-control" placeholder="Adınızı girin">
</div>
<div class="mb-3">
  <label class="form-label">Kullanıcı Adı</label>
  <input type="text" class="form-control" placeholder="@kullaniciadi">
</div>
<div class="mb-3">
  <label class="form-label">E-posta</label>
  <input type="email" class="form-control" placeholder="mail@ornek.com">
</div>

<!-- Şifre Değiştir -->
<hr>
<h6 class="mb-3">Şifre Değiştir</h6>
<div class="mb-3">
  <label class="form-label">Mevcut Şifre</label>
  <input type="password" class="form-control">
</div>
<div class="mb-3">
  <label class="form-label">Yeni Şifre</label>
  <input type="password" class="form-control">
</div>
<div class="mb-3">
  <label class="form-label">Yeni Şifre (Tekrar)</label>
  <input type="password" class="form-control">
</div>

<!-- Tercihler -->
<hr>
<h6 class="mb-3">Tercihler</h6>
<div class="form-check form-switch mb-2">
  <input class="form-check-input" type="checkbox" id="notifSwitch" checked>
  <label class="form-check-label" for="notifSwitch">Bildirimleri Aç</label>
</div>
<div class="form-check form-switch mb-4">
  <input class="form-check-input" type="checkbox" id="darkModeSwitch">
  <label class="form-check-label" for="darkModeSwitch">Karanlık Mod</label>
</div>

<!-- Kaydet Butonu -->
<div class="d-grid">
  <button type="submit" class="btn btn-primary"><i class="fa-solid fa-floppy-disk me-1"></i> Kaydet</button>
</div>
    </form>

  </div>
</div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
