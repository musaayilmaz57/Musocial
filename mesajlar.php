<!DOCTYPE html>
<html lang="tr">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Musocial - Mesajlar</title>
 <link rel="stylesheet" href="style.css"> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />   <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
<style>
 /* Sohbet Penceresinin Boyutu İçin Basit CSS */
 .chat-box {
 height: calc(100vh - 180px); /* Ekran yüksekliğinden üst ve alt boşlukları çıkar */
 overflow-y: auto;
 }
</style>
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
 <li class="nav-item mb-2"><a href="mesajlar.php" class="nav-link text-primary fw-bold"> <i class="fa-solid fa-message"></i> Mesajlar</a></li>           <li class="nav-item mb-2"><a href="profil.php" class="nav-link text-dark"><i class="fa-regular fa-user"></i> Profil</a></li>
 <li class="nav-item mb-2"><a href="ayarlar.php" class="nav-link text-dark"><i class="fa-solid fa-gear"></i> Ayarlar</a></li>
        </ul>
      </nav>

            <main class="col-md-6 col-lg-7 p-0 d-flex bg-white border-end"> 
        
                <div class="col-lg-5 col-12 border-end p-0">
          <h4 class="p-3 border-bottom mb-0 fw-bold text-primary">Mesajlar</h4>
          
                    <div class="p-3 border-bottom">
            <input type="text" class="form-control rounded-pill" placeholder="Sohbetlerde Ara...">
          </div>

                    <div class="list-group list-group-flush" style="max-height: calc(100vh - 120px); overflow-y: auto;">
            
                        <a href="#" class="list-group-item list-group-item-action active border-start border-primary border-4 p-3" aria-current="true">
              <div class="d-flex align-items-center">
                <img src="img/arda.jpg" class="rounded-circle me-3" alt="Profil" width="50" height="50" style="object-fit: cover;">
                <div class="w-100">
                  <div class="d-flex justify-content-between">
                    <h6 class="mb-1">Arda Demirci</h6>
                    <small class="fw-bold">Şimdi</small>
                  </div>
                  <p class="mb-1 small">Yeni özellikler ne zaman geliyor?</p>
                </div>
              </div>
            </a>

                        <a href="#" class="list-group-item list-group-item-action border-start border-warning border-4 p-3">
              <div class="d-flex align-items-center">
                <img src="img/hadıse_pp.jpg" class="rounded-circle me-3" alt="Profil" width="50" height="50" style="object-fit: cover;">
                <div class="w-100">
                  <div class="d-flex justify-content-between">
                    <h6 class="mb-1">HadiseMuzik</h6>
                    <small class="text-danger fw-bold">1d önce</small>
                  </div>
                  <p class="mb-1 small fw-bold">Yeni albüm tasarımlarını gördün mü?</p>
                </div>
              </div>
            </a>

                        <a href="#" class="list-group-item list-group-item-action p-3">
              <div class="d-flex align-items-center">
                <img src="img/turkiye_pp.jpg" class="rounded-circle me-3" alt="Profil" width="50" height="50" style="object-fit: cover;">
                <div class="w-100">
                  <div class="d-flex justify-content-between">
                    <h6 class="mb-1">Türkiye</h6>
                    <small class="text-muted">3s önce</small>
                  </div>
                  <p class="mb-1 small text-muted">Tamamdır, yarın toplantıda görüşelim.</p>
                </div>
              </div>
            </a>
                      </div>
        </div>

                <div class="col-lg-7 d-none d-lg-block p-0">
          
                    <div class="d-flex align-items-center p-3 border-bottom bg-light">
            <img src="img/arda.jpg" class="rounded-circle me-3" alt="Profil" width="40" height="40" style="object-fit: cover;">
            <h6 class="mb-0 fw-bold">Arda Demirci <span class="text-muted small">(@ardademirci)</span></h6>
          </div>
          
                    <div class="p-3 chat-box d-flex flex-column-reverse">
                        <div class="d-flex justify-content-start mb-3">
              <img src="img/arda.jpg" class="rounded-circle me-2" alt="Profil" width="30" height="30" style="object-fit: cover;">
              <div class="p-2 bg-light rounded-3 shadow-sm" style="max-width: 70%;">
                Yeni özellikler ne zaman geliyor? Kullanıcılar sabırsızlanıyor!
                <div class="text-muted small text-end mt-1">Şimdi</div>
              </div>
            </div>
            
                        <div class="d-flex justify-content-end mb-3">
              <div class="p-2 bg-primary text-white rounded-3 shadow-sm" style="max-width: 70%;">
                Tamamdır Arda, şu an test aşamasındalar. Haftaya duyurusunu yapmayı planlıyoruz.
                <div class="text-end small mt-1 opacity-75">10:30</div>
              </div>
            </div>

                        <div class="d-flex justify-content-start mb-3">
              <img src="img/arda.jpg" class="rounded-circle me-2" alt="Profil" width="30" height="30" style="object-fit: cover;">
              <div class="p-2 bg-light rounded-3 shadow-sm" style="max-width: 70%;">
                Merhaba Msaid, yeni sosyal ağımız Musocial için son geliştirmeler ne durumda?
 <div class="text-muted small text-end mt-1">10:28</div>
 </div>
</div>
 </div>

 <div class="p-3 border-top">
<div class="input-group">
<input type="text" class="form-control rounded-pill-start" placeholder="Mesaj yazın...">
<button class="btn btn-primary rounded-pill-end ms-2"><i class="fa-solid fa-paper-plane"></i></button>
 </div>
 </div>
 </div>
 </main>

<aside class="col-lg-3 d-none d-lg-block bg-white border-start p-3">
 <h5 class="mb-3">İletişim Bilgileri</h5>
<p class="text-muted small">Mesajlaşma alanında sağ panel genellikle boştur veya sohbet ettiğiniz kişinin profili gösterilir.</p>
 </aside>

</div>
 </div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>