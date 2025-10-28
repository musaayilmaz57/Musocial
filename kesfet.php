<!DOCTYPE html>
<html lang="tr">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Musocial - Keşfet</title>
   <link rel="stylesheet" href="style.css"> 
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" /> <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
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
     <li class="nav-item mb-2"><a href="kesfet.php" class="nav-link text-primary fw-bold"><i class="fa-solid fa-compass"></i> Keşfet</a></li>  
<li class="nav-item mb-2"><a href="bildirimler.php" class="nav-link text-dark"><i class="fa-regular fa-bell"></i> Bildirimler</a></li>
     <li class="nav-item mb-2"><a href="mesajlar.php" class="nav-link text-dark"> <i class="fa-regular fa-message"></i> Mesajlar</a></li>
     <li class="nav-item mb-2"><a href="profil.php" class="nav-link text-dark"><i class="fa-regular fa-user"></i> Profil</a></li>
     <li class="nav-item mb-2"><a href="ayarlar.php" class="nav-link text-dark"><i class="fa-solid fa-gear"></i> Ayarlar</a></li>
    </ul>
   </nav>

      <main class="col-md-6 col-lg-7 p-4">
    
    <h3 class="mb-4 text-primary"><i class="fa-solid fa-compass me-2"></i> Keşfet</h3>

        <div class="input-group mb-4">
     <input type="text" class="form-control rounded-pill pe-5" placeholder="Musocial'da Ara...">
     <span class="input-group-text bg-transparent border-0 position-absolute end-0" style="z-index: 1;">
      <i class="fa-solid fa-magnifying-glass text-muted"></i>
     </span>
    </div>

        <div class="card mb-4">
     <div class="card-header bg-white fw-bold">🔥 Popüler Trendler</div>
     <ul class="list-group list-group-flush">
      <li class="list-group-item d-flex justify-content-between align-items-center">
       <div>#Musocial <div class="text-muted small">12.5K Gönderi</div></div>
       <i class="fa-solid fa-chevron-right text-muted"></i>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center">
       <div>#Türkiye <div class="text-muted small">11.1K Gönderi</div></div>
       <i class="fa-solid fa-chevron-right text-muted"></i>
      </li>
      <li class="list-group-item d-flex justify-content-between align-items-center">
       <div>#SosyalAğ<div class="text-muted small">6.9K Gönderi</div></div>
       <i class="fa-solid fa-chevron-right text-muted"></i>
      </li>
     </ul>
    </div>

        <div class="card mb-4">
     <div class="card-header bg-white fw-bold">🤝 Takip Edebileceğin Kişiler</div>
     <ul class="list-group list-group-flush">
            <li class="list-group-item d-flex justify-content-between align-items-center">
       <div class="d-flex align-items-center">
        <img src="img/arda.jpg" class="rounded-circle me-3" alt="Profil" width="50" height="50" style="object-fit: cover;">
        <div>
         <h6 class="mb-0">Arda Demirci</h6>
         <p class="text-muted small mb-0">@ardademirci</p>
        </div>
       </div>
       <button class="btn btn-sm btn-primary">Takip Et</button>
      </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
       <div class="d-flex align-items-center">
        <img src="img/turkiye_pp.jpg" class="rounded-circle me-3" alt="Profil" width="50" height="50" style="object-fit: cover;">
        <div>
         <h6 class="mb-0">Türkiye Resmi</h6>
         <p class="text-muted small mb-0">@Turkiye</p>
        </div>
       </div>
       <button class="btn btn-sm btn-primary">Takip Et</button>
      </li>
            <li class="list-group-item d-flex justify-content-between align-items-center">
       <div class="d-flex align-items-center">
        <img src="img/mugeanlı_pp.jpg" class="rounded-circle me-3" alt="Profil" width="50" height="50" style="object-fit: cover;">
        <div>
         <h6 class="mb-0">Müge Anlı Fan</h6>
         <p class="text-muted small mb-0">@mugeanlifan</p>
        </div>
       </div>
       <button class="btn btn-sm btn-primary">Takip Et</button>
      </li>
     </ul>
 </div>
 <h4 class="mt-4 mb-3">Öne Çıkan Gönderiler</h4>
 <div class="card mb-3">
     <div class="card-body">
      <div class="d-flex align-items-center mb-2">
       <img src="img/arda.jpg" class="rounded-circle me-2" alt="Profil Fotoğrafı" width="60" height="60" style="object-fit: cover;">
       <div>
        <h6 class="card-title mb-0">@ardademirci</h6>
        <p class="text-muted small mb-0">5 saat önce</p>
       </div>
      </div>
      <p class="card-text mt-2">Yeni özellikler yolda! Takipte kalın 👀 #YeniProje</p>
      <img src="img/arda_post.png" alt="" class="img-fluid rounded" style="max-height: 500px; object-fit: cover;">
          <div class="d-flex justify-content-start gap-3 mt-2">
  <button class="btn btn-sm btn-outline-danger action-btn like-btn"><i class="fa-solid fa-heart"></i> Beğen</button>
  <button class="btn btn-sm btn-outline-secondary action-btn comment-btn"><i class="fa-regular fa-comment"></i> Yorum</button>
  <button class="btn btn-sm btn-outline-primary action-btn share-btn"><i class="fa-solid fa-share"></i> Paylaş</button>
</div>
     </div>
    </div>
    
        <div class="card mb-3">
     <div class="card-body">
      <div class="d-flex align-items-center mb-2">
       <img src="img/hadıse_pp.jpg" class="rounded-circle me-2" alt="Profil Fotoğrafı" width="60" height="60" style="object-fit: cover;">
       <div>
        <h6 class="card-title mb-0">@HadiseMuzik</h6>
        <p class="text-muted small mb-0">1 gün önce</p>
       </div>
      </div>
      <p class="card-text mt-2">Stüdyodan selamlar! Yeni şarkı için çok heyecanlıyım. Sürprizler yolda! 🎶 #Müzik #Populer</p>
      <img src="img/hadıse_post.png" alt="" class="img-fluid rounded" style="max-height: 500px; object-fit: cover;">
         <div class="d-flex justify-content-start gap-3 mt-2">
  <button class="btn btn-sm btn-outline-danger action-btn like-btn"><i class="fa-solid fa-heart"></i> Beğen</button>
  <button class="btn btn-sm btn-outline-secondary action-btn comment-btn"><i class="fa-regular fa-comment"></i> Yorum</button>
  <button class="btn btn-sm btn-outline-primary action-btn share-btn"><i class="fa-solid fa-share"></i> Paylaş</button>
</div>
     </div>
    </div>

    
   </main>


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

  // Yorum ekleme ve LocalStorage
  document.querySelectorAll('.post').forEach(post => {
    const postId = post.dataset.id;
    const commentBtn = post.querySelector('.comment-btn');
    const commentInputDiv = post.querySelector('.comment-input');
    const commentSend = post.querySelector('.comment-send');
    const commentText = post.querySelector('.comment-text');
    const commentsList = post.querySelector('.comments-list');

    // LocalStorage'dan yükle
    const storedComments = JSON.parse(localStorage.getItem('comments_'+postId) || '[]');
    storedComments.forEach(c => {
const div = document.createElement('div');
div.classList.add('mb-1');
div.innerHTML = `<strong>${c.user}:</strong> ${c.text}`;
commentsList.appendChild(div);
    });

    commentBtn.addEventListener('click', () => {
commentInputDiv.classList.toggle('d-none');
commentText.focus();
    });

    commentSend.addEventListener('click', () => {
const text = commentText.value.trim();
if(!text) return;

const newComment = { user: "ARDA", text };
const div = document.createElement('div');
div.classList.add('mb-1');
div.innerHTML = `<strong>${newComment.user}:</strong> ${newComment.text}`;
commentsList.appendChild(div);

// LocalStorage'a ekle
storedComments.push(newComment);
localStorage.setItem('comments_'+postId, JSON.stringify(storedComments));

commentText.value = '';
    });

    commentText.addEventListener('keypress', (e) => {
if(e.key === 'Enter') commentSend.click();
    });
  });
</script>
 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>