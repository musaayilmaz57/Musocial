<!doctype html>
<html lang="tr">
<head>
<meta charset="utf-8">
<title>Kayıt Ol</title>
<style>
  body{font-family:Arial;background:#e9f1f7;display:flex;align-items:center;justify-content:center;height:100vh;margin:0;}
  .box{background:#fff;padding:30px;border-radius:12px;box-shadow:0 5px 15px rgba(0,0,0,0.1);width:320px;text-align:center;}
  input{width:100%;padding:10px;margin:8px 0;border:1px solid #ccc;border-radius:6px;}
  button{width:100%;padding:12px;background:#28a745;color:#fff;border:none;border-radius:6px;font-weight:bold;cursor:pointer;}
  button:hover{background:#218838;}
  a{text-decoration:none;display:block;text-align:center;margin-top:12px;color:#1d9bf0;}
</style>
</head>
<body>
<div class="box">
  <h2>Kayıt Ol</h2>
  <form>
    <input type="text" placeholder="Ad Soyad" required>
    <input type="email" placeholder="Email" required>
    <input type="password" placeholder="Şifre" required>
    <button type="button" onclick="location.href='login.php'">Kayıt Ol</button>
  </form>
  <a href="login.php">Zaten hesabın var mı? Giriş Yap</a>
</div>
</body>
</html>
