<!DOCTYPE html>
<html lang="tr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Musocial</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
  <style>
    body { background-color: #f8f9fa; }
    .action-btn { position: relative; overflow: hidden; }
    .floating-icon {
position: absolute;
font-size: 20px;
animation: float-up 1s ease-out forwards;
pointer-events: none;
    }
    @keyframes float-up {
0% { transform: translateY(0) scale(1); opacity: 1; }
50% { transform: translateY(-30px) scale(1.5); opacity: 0.8; }
100% { transform: translateY(-60px) scale(0.5); opacity: 0; }
    }
  </style>
</head>
<body>
<?php
$tag = isset($_GET['tag']) ? $_GET['tag'] : null;

$posts = [
  ["id"=>1,"user" => "@msaidbiray", "pp" => "img/said.jpg", "text" => "Bu Musocial'daki ilk gönderim! 🚀 #musocial", "img" => "img/said_post.png"],
  ["id"=>2,"user" => "@ardademirci", "pp" => "img/arda.jpg", "text" => "Abim ve ben mezuniyet hatırası 👀 #sosyalağ", "img" => "img/arda_post.png"],
  ["id"=>3,"user" => "@Turkiye", "pp" => "img/turkiye_pp.jpg", "text" => "Güzel bir gün Türkiye'de ☀️ #Türkiye", "img" => "img/turkiye_post.png"],
  ["id"=>4,"user" => "@mugeanlı", "pp" => "img/mugeanlı_pp.jpg", "text" => "Mutlu Sabahlar! Takipte kalın 👀 #Türkiye", "img" => "img/mugeanlı_post.png"],
  ["id"=>5,"user" => "@hadise", "pp" => "img/hadıse_pp.jpg", "text" => "Yeni şarkım yayında! 🎶 #musocial", "img" => "img/hadıse_post.png"]
];
?>
  <div class="container-fluid">
    <div class="row min-vh-100">

<!-- Sol Menü -->
<nav class="col-md-3 col-lg-2 bg-white border-end p-3 d-none d-md-block">
  <div class="d-flex align-items-center">
    <img src="img/logo.jpg" class="rounded-circle me-2" alt="" width="60" height="60" style="object-fit: cover;">
    <h2 class="text-primary fw-bold mb-0">Musocial</h2>
  </div>
  <ul class="nav flex-column mt-4">
    <li class="nav-item mb-2"><a href="index.php" class="nav-link text-dark"><i class="fa-regular fa-house"></i> Ana Sayfa</a></li>
    <li class="nav-item mb-2"><a href="kesfet.php" class="nav-link text-dark"><i class="fa-regular fa-compass"></i> Keşfet</a></li>
    <li class="nav-item mb-2"><a href="bildirimler.php" class="nav-link text-dark"><i class="fa-regular fa-bell"></i> Bildirimler</a></li>
    <li class="nav-item mb-2"><a href="mesajlar.php" class="nav-link text-dark"><i class="fa-regular fa-message"></i> Mesajlar</a></li>
    <li class="nav-item mb-2"><a href="profil.php" class="nav-link text-dark"><i class="fa-regular fa-user"></i> Profil</a></li>
    <li class="nav-item mb-2"><a href="ayarlar.php" class="nav-link text-dark"><i class="fa-solid fa-gear"></i> Ayarlar</a></li>
    <li class="nav-item mb-2 mt-3"><a href="login.php" class="nav-link text-dark"><i class="fa-solid fa-right-to-bracket"></i> Giriş Yap</a></li>
  <li class="nav-item mb-2"><a href="register.php" class="nav-link text-dark"><i class="fa-solid fa-user-plus"></i> Kayıt Ol</a></li> 
  </ul>
</nav> 

<!-- Gönderi Akışı -->
<main class="col-md-6 col-lg-7 p-4">
  
  <!-- Gönderi Oluştur -->
  <div class="card mb-4">
    <div class="card-body">
<textarea class="form-control mb-2" rows="3" placeholder="Ne düşünüyorsun?"></textarea>
<button class="btn btn-primary float-end">Gönder</button>
    </div>
  </div>

  <?php if ($tag): ?>
    <h5 class="text-primary mb-3">#<?= htmlspecialchars($tag) ?> etiketiyle ilgili gönderiler</h5>
  <?php endif; ?>

  <?php
  $found = false;
  foreach ($posts as $post):
    if ($tag && stripos($post["text"], "#$tag") === false) continue;
    $found = true;
  ?>
  <!-- Gönderi -->
  <div class="card mb-3 post" data-id="<?= $post['id'] ?>">
    <div class="card-body">
<div class="d-flex align-items-center mb-2">
  <img src="<?= $post['pp'] ?>" class="rounded-circle me-2" alt="Profil Fotoğrafı" width="60" height="60" style="object-fit: cover;">
  <h5 class="card-title mb-0"><?= htmlspecialchars($post["user"]) ?></h5>
</div>
<p class="card-text mt-2"><?= htmlspecialchars($post["text"]) ?></p>
<img src="<?= $post["img"] ?>" alt="" width="400" height="500" style="object-fit: cover;">

<!-- Butonlar -->
<div class="d-flex justify-content-start gap-3 mt-2">
  <button class="btn btn-sm btn-outline-danger action-btn like-btn"><i class="fa-solid fa-heart"></i> Beğen</button>
  <button class="btn btn-sm btn-outline-secondary action-btn comment-btn"><i class="fa-regular fa-comment"></i> Yorum</button>
  <button class="btn btn-sm btn-outline-primary action-btn share-btn"><i class="fa-solid fa-share"></i> Paylaş</button>
</div>

<!-- Yorumlar listesi -->
<div class="comments-list mt-3"></div>

<!-- Yorum alanı gizli -->
<div class="comment-input mt-2 d-none">
  <input type="text" class="form-control mb-1 comment-text" placeholder="Yorum yaz...">
  <button class="btn btn-primary btn-sm comment-send">Gönder</button>
</div>

    </div>
  </div>
  <?php endforeach; ?>

  <?php if (!$found): ?>
    <p class="text-muted">Bu etiketle ilgili gönderi bulunamadı.</p>
  <?php endif; ?>
</main>

<!-- Sağ Panel -->
<aside class="col-lg-3 d-none d-lg-block bg-white border-start p-3">
  <h5 class="mb-3">Gündemdekiler</h5>
  <ul class="list-group list-group-flush">
    <li class="list-group-item"><a href="index.php?tag=musocial" class="text-decoration-none text-dark">#musocial</a></li>
    <li class="list-group-item"><a href="index.php?tag=Türkiye" class="text-decoration-none text-dark">#Türkiye</a></li>
    <li class="list-group-item"><a href="index.php?tag=sosyalağ" class="text-decoration-none text-dark">#sosyalağ</a></li>
  </ul>
</aside>

    </div>
  </div>

<script>
  // Buton animasyonu ve uçan ikon
  document.querySelectorAll('.action-btn').forEach(btn => {
    btn.addEventListener('click', () => {
btn.classList.add('clicked');
let icon = '❤️';
if(btn.classList.contains('comment-btn')) icon = '💬';
if(btn.classList.contains('share-btn')) icon = '📤';

const flying = document.createElement('span');
flying.classList.add('floating-icon');
flying.textContent = icon;
btn.appendChild(flying);

setTimeout(() => flying.remove(), 1000);

const i = btn.querySelector('i');
i.style.transform = 'scale(1.3)';
setTimeout(() => i.style.transform = 'scale(1)', 200);
    });
  });

 
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
