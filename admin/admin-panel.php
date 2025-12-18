<?php
ini_set('session.save_path', __DIR__ . '/sessions');
session_name('GFJ_ADMIN');
session_start();

if (empty($_SESSION['admin_logged'])) {
  header('Location: login.php');
  exit;
}
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Panel administracyjny – GFJ</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
:root{
  --bg:#f6f2ee;
  --card:#ffffff;
  --accent:#47346a;
  --accent-soft:#e2a72e;
  --text:#333;
}

*{ box-sizing:border-box; }

body{
  margin:0;
  min-height:100vh;
  background:var(--bg);
  font-family:'Lora', serif;
  color:var(--text);
  padding:40px 24px;
}

.header{
  display:flex;
  align-items:center;
  justify-content:space-between;
  max-width:1100px;
  margin:0 auto 40px;
}

.header-left{
  display:flex;
  align-items:center;
  gap:16px;
}

.header img{
  width:64px;
}

.header h1{
  margin:0;
  font-size:26px;
  color:var(--accent);
}

.logout{
  text-decoration:none;
  font-size:14px;
  padding:10px 16px;
  border-radius:12px;
  background:#eee;
  color:#333;
  transition:.2s ease;
}
.logout:hover{
  background:#ddd;
}

.panel{
  max-width:1100px;
  margin:0 auto;
}

.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:24px;
}

.card{
  background:var(--card);
  border-radius:18px;
  padding:32px 20px;
  text-align:center;
  text-decoration:none;
  color:var(--text);
  box-shadow:0 12px 30px rgba(0,0,0,.06);
  transition:.25s ease;
  border:1px solid transparent;
}

.card:hover{
  transform:translateY(-4px);
  border-color:var(--accent);
}

.card h2{
  margin:0;
  font-size:18px;
  color:var(--accent);
}

.card p{
  margin:10px 0 0;
  font-size:14px;
  opacity:.75;
}

.footer{
  max-width:1100px;
  margin:40px auto 0;
  text-align:center;
  font-size:13px;
  opacity:.6;
}

@media (max-width:600px){
  body{ padding:24px 16px; }
  .header{ flex-direction:column; gap:20px; }
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
  <div class="header-left">
    <img src="../imgs/navbar/logo.png" alt="GFJ">
    <h1>Panel administracyjny</h1>
  </div>

  <a href="logout.php" class="logout">🚪 Wyloguj</a>
</div>

<!-- PANEL -->
<div class="panel">
  <div class="grid">

    <a class="card" href="sections/hero-service.php">
      <h2>HERO</h2>
      <p>Zdjęcia główne i treść startowa</p>
    </a>

    <a class="card" href="sections/products-service.php">
      <h2>PRODUCTS</h2>
      <p>Produkty, ceny i opisy</p>
    </a>

    <a class="card" href="sections/about-service.php">
      <h2>ABOUT</h2>
      <p>Sekcja „O nas”</p>
    </a>

    <a class="card" href="sections/recommended-service.php">
      <h2>RECOMMENDED</h2>
      <p>Polecane produkty</p>
    </a>

    <a class="card" href="sections/reviews-service.php">
      <h2>REVIEWS</h2>
      <p>Opinie klientów</p>
    </a>

    <a class="card" href="sections/coop-service.php">
      <h2>COOPERATION</h2>
      <p>Współpraca i partnerzy</p>
    </a>

  </div>
</div>

<div class="footer">
  Go For Joy • Panel administracyjny
</div>

</body>
</html>
