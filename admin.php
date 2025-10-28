<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Admin Paneli</title>
<style>
  *{box-sizing:border-box;margin:0;padding:0;font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;}
  body{background:#f3f4f6;display:flex;min-height:100vh;color:#111827;}

  /* Sidebar */
  .sidebar{width:250px;background:#1d4ed8;color:#fff;display:flex;flex-direction:column;justify-content:space-between;position:fixed;top:0;bottom:0;left:0;}
  .sidebar .logo{font-size:20px;font-weight:bold;text-align:center;padding:20px 0;background:#1e40af;}
  .sidebar ul{list-style:none;padding:10px;}
  .sidebar li{margin:10px 0;}
  .sidebar a{color:#cbd5e1;text-decoration:none;padding:10px 20px;display:block;border-radius:6px;}
  .sidebar a:hover{background:#2563eb;color:#fff;}
  .sidebar footer{text-align:center;padding:15px;font-size:13px;color:#94a3b8;border-top:1px solid rgba(255,255,255,0.2);}

  /* Main Area */
  main{margin-left:250px;padding:20px;flex:1;}
  header{display:flex;justify-content:space-between;align-items:center;background:#fff;padding:15px 25px;border-radius:10px;box-shadow:0 1px 4px rgba(0,0,0,0.1);}
  header input{padding:8px 10px;width:250px;border:1px solid #d1d5db;border-radius:6px;}
  header .user{display:flex;align-items:center;gap:10px;}
  .user img{width:38px;height:38px;border-radius:50%;border:2px solid #2563eb;}
  .user span{font-weight:600;}

  /* Dashboard Cards */
  .cards{margin:25px 0;display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:20px;}
  .card{background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 6px rgba(0,0,0,0.05);text-align:center;}
  .card h3{color:#2563eb;margin-bottom:10px;}
  .card p{font-size:22px;font-weight:bold;color:#111827;}

  /* Table */
  .table-box{background:#fff;padding:20px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.08);}
  table{width:100%;border-collapse:collapse;margin-top:10px;}
  th,td{padding:12px 10px;text-align:left;border-bottom:1px solid #e5e7eb;}
  th{background:#eff6ff;color:#1e40af;}
  tr:hover{background:#f9fafb;}
  .actions button{padding:6px 10px;border:none;border-radius:5px;font-size:13px;margin-right:5px;cursor:pointer;}
  .add{background:#16a34a;color:#fff;}
  .edit{background:#facc15;color:#000;}
  .delete{background:#dc2626;color:#fff;}

  /* Responsive */
  @media(max-width:768px){
    .sidebar{position:relative;width:100%;flex-direction:row;align-items:center;}
    .sidebar ul{display:flex;justify-content:space-around;width:100%;}
    main{margin-left:0;margin-top:80px;}
  }
</style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <div>
      <div class="logo">Admin Panel</div>
      <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="admin.php" style="background:#2563eb;">👤 Kullanıcılar</a></li>
        <li><a href="gonderiler.php">📄 Gönderiler</a></li>
        <li><a href="ayarlarr.php">⚙️ Ayarlar</a></li>
          <li><a href="index.php">🔹 Siteye Git</a></li> <!-- Bu satır eklendi -->

      </ul>
    </div>
    <footer>© 2025 Musocial</footer>
  </div>

  <!-- Main -->
  <main>
    <header>
      <input type="text" placeholder="Kullanıcı ara...">
      <div class="user">
        <img src="https://i.pravatar.cc/100?img=12" alt="Admin">
        <span>Admin</span>
      </div>
    </header>

    <!-- Cards -->
    <div class="cards">
      <div class="card">
        <h3>Toplam Kullanıcı</h3>
        <p>125</p>
      </div>
      <div class="card">
        <h3>Aktif Kullanıcı</h3>
        <p>89</p>
      </div>
      <div class="card">
        <h3>Banlı Kullanıcı</h3>
        <p>7</p>
      </div>
      <div class="card">
        <h3>Yeni Kayıtlar</h3>
        <p>15</p>
      </div>
    </div>

    <!-- Table -->
    <div class="table-box">
      <h2>Kullanıcı Yönetimi</h2>
      <div style="margin:10px 0;">
        <button class="add">➕ Yeni Kullanıcı Ekle</button>
      </div>
      <table>
        <thead>
          <tr>
            <th>Ad Soyad</th>
            <th>Email</th>
            <th>Durum</th>
            <th>İşlemler</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>Ahmet Yılmaz</td>
            <td>ahmet@mail.com</td>
            <td>Aktif</td>
            <td class="actions">
              <button class="edit">Düzenle</button>
              <button class="delete">Sil</button>
            </td>
          </tr>
          <tr>
            <td>Ayşe Demir</td>
            <td>ayse@mail.com</td>
            <td>Banlı</td>
            <td class="actions">
              <button class="edit">Düzenle</button>
              <button class="delete">Sil</button>
            </td>
          </tr>
          <tr>
            <td>Mehmet Kaya</td>
            <td>mehmet@mail.com</td>
            <td>Aktif</td>
            <td class="actions">
              <button class="edit">Düzenle</button>
              <button class="delete">Sil</button>
            </td>
          </tr>
        </tbody>
      </table>
    </div>
  </main>

</body>
</html>
