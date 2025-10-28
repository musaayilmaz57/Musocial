<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Ayarlar</title>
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
  .settings{background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
  .settings h3{margin-bottom:15px;color:#2563eb;}
  label{display:block;margin-top:10px;font-weight:600;}
  input, select{width:100%;padding:10px;margin-top:5px;border:1px solid #ccc;border-radius:6px;}
  button{margin-top:15px;background:#2563eb;color:#fff;border:none;padding:10px 15px;border-radius:6px;cursor:pointer;}
</style>
</head>
<body>
<div class="sidebar">
  <div>
    <div class="logo">Admin Panel</div>
    <ul>
<li><a href="dashboard.php">🏠 Dashboard</a></li>
<li><a href="admin.php">👤 Kullanıcılar</a></li>
<li><a href="gonderiler.php">📝 Gönderiler</a></li>
<li><a href="ayarlarr.php" class="active">⚙️ Ayarlar</a></li>
    <li><a href="index.php">🔹 Siteye Git</a></li> <!-- Bu satır eklendi -->

    </ul>
  </div>
  <footer>© 2025 Musocial</footer>
</div>
<main>
  <header><h2>Ayarlar</h2></header>
  <div class="settings">
    <h3>Profil Bilgileri</h3>
    <form>
<label>Ad Soyad</label>
<input type="text" value="Admin Kullanıcısı">
<label>Email</label>
<input type="email" value="admin@twitter.com">
<label>Parola</label>
<input type="password" placeholder="Yeni parola gir">
<button>Güncelle</button>
    </form>

    <hr style="margin:25px 0; border:0; border-top:1px solid #e5e7eb;">

    <h3>Site Ayarları</h3>
    <form>
<label>Tema Rengi</label>
<select>
  <option>Mavi (Varsayılan)</option>
  <option>Koyu</option>
  <option>Açık</option>
</select>
<label>Dil</label>
<select>
  <option>Türkçe</option>
  <option>İngilizce</option>
</select>
<button>Kaydet</button>
    </form>
  </div>
</main>
</body>
</html>
