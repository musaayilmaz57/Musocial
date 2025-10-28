<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Gönderiler</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0;font-family:'Segoe UI',sans-serif;}
  body{display:flex;background:#f3f4f6;color:#111827;}
  .sidebar{width:250px;background:#1d4ed8;color:#fff;display:flex;flex-direction:column;justify-content:space-between;position:fixed;top:0;bottom:0;left:0;}
  .logo{font-size:20px;font-weight:bold;text-align:center;padding:20px 0;background:#1e40af;}
  ul{list-style:none;padding:10px;}
  li{margin:10px 0;}
  a{color:#cbd5e1;text-decoration:none;padding:10px 20px;display:block;border-radius:6px;}
  a:hover, .active{background:#2563eb;color:#fff;}
  footer{text-align:center;padding:15px;font-size:13px;color:#94a3b8;border-top:1px solid rgba(255,255,255,0.2);}
  main{margin-left:250px;padding:20px;flex:1;}
  header{background:#fff;padding:15px 25px;border-radius:10px;box-shadow:0 1px 4px rgba(0,0,0,0.1);margin-bottom:20px;}
  .form-box, .table-box{background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);margin-bottom:25px;}
  form input, form textarea{width:100%;padding:10px;margin:5px 0;border:1px solid #ccc;border-radius:6px;}
  form button{background:#2563eb;color:#fff;border:none;padding:10px 15px;border-radius:6px;cursor:pointer;}
  table{width:100%;border-collapse:collapse;margin-top:10px;}
  th,td{padding:12px;text-align:left;border-bottom:1px solid #e5e7eb;}
  th{background:#eff6ff;color:#1e40af;}
  .edit{background:#facc15;color:#000;border:none;padding:5px 8px;border-radius:4px;}
  .delete{background:#dc2626;color:#fff;border:none;padding:5px 8px;border-radius:4px;}
</style>
</head>
<body>
<div class="sidebar">
  <div>
    <div class="logo">Admin Panel</div>
    <ul>
<li><a href="dashboard.php">🏠 Dashboard</a></li>
<li><a href="admin.php">👤 Kullanıcılar</a></li>
<li><a href="gonderiler.php" class="active">📝 Gönderiler</a></li>
<li><a href="ayarlar.php">⚙️ Ayarlar</a></li>
    <li><a href="index.php">🔹 Siteye Git</a></li> <!-- Bu satır eklendi -->

    </ul>
  </div>
  <footer>© 2025 Musocial</footer>
</div>
<main>
  <header><h2>Gönderi Yönetimi</h2></header>

  <div class="form-box">
    <h3>Yeni Gönderi Oluştur</h3>
    <form>
<input type="text" placeholder="Başlık">
<textarea rows="5" placeholder="Gönderi içeriği..."></textarea>
<input type="text" placeholder="Yazar">
<button>Paylaş</button>
    </form>
  </div>

  <div class="table-box">
    <h3>Gönderi Listesi</h3>
    <table>
<thead><tr><th>Başlık</th><th>Yazar</th><th>Tarih</th><th>İşlemler</th></tr></thead>
<tbody>
  <tr><td>Yeni Tema Hazır!</td><td>Admin</td><td>24.10.2025</td><td><button class="edit">Düzenle</button> <button class="delete">Sil</button></td></tr>
  <tr><td>Site Güncellemesi</td><td>Ahmet</td><td>22.10.2025</td><td><button class="edit">Düzenle</button> <button class="delete">Sil</button></td></tr>
</tbody>
    </table>
  </div>
</main>
</body>
</html>
