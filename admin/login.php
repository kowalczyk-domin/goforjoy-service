<?php
ini_set('session.save_path', __DIR__ . '/sessions');
session_name('GFJ_ADMIN');
session_start();

require_once __DIR__ . '/config.php';

$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $pass = $_POST['password'] ?? '';

  if (password_verify($pass, ADMIN_PASSWORD_HASH)) {
    session_regenerate_id(true);
    $_SESSION['admin_logged'] = true;
    header('Location: admin-panel.php');
    exit;
  } else {
    $error = 'Nieprawidłowe hasło';
  }
}



?>
<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>Logowanie – GFJ Admin</title>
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
  display:flex;
  align-items:center;
  justify-content:center;
  background:var(--bg);
  font-family:'Lora', serif;
  color:var(--text);
}

.login-card{
  background:var(--card);
  width:100%;
  max-width:360px;
  padding:40px 32px;
  border-radius:18px;
  box-shadow:0 20px 50px rgba(0,0,0,.08);
  text-align:center;
}

.login-card h1{
  margin:0 0 8px;
  font-size:24px;
  color:var(--accent);
}

.login-card p{
  margin:0 0 24px;
  font-size:14px;
  opacity:.8;
}

input{
  width:100%;
  padding:12px 14px;
  border-radius:10px;
  border:1px solid #ddd;
  font-size:15px;
  margin-bottom:16px;
  outline:none;
}

input:focus{
  border-color:var(--accent);
}

button{
  width:100%;
  padding:12px;
  border:none;
  border-radius:12px;
  background:var(--accent);
  color:#fff;
  font-size:15px;
  cursor:pointer;
  transition:.2s ease;
}

button:hover{
  background:#35264f;
}

.error{
  background:#fdecea;
  color:#a40000;
  padding:10px;
  border-radius:8px;
  margin-bottom:16px;
  font-size:14px;
}

.back{
  display:inline-block;
  margin-top:18px;
  font-size:13px;
  text-decoration:none;
  color:var(--accent);
  opacity:.7;
}
.back:hover{ opacity:1; }

.logo{
  width:90px;
  margin-bottom:20px;
}
</style>
</head>

<body>

<div class="login-card">

  <!-- opcjonalnie logo -->
  <img src="../imgs/navbar/logo.png" alt="GFJ" class="logo">

  <h1>Panel administracyjny</h1>
  <p>Go For Joy</p>

  <?php if ($error): ?>
    <div class="error"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>

<form method="post" action="/admin/login.php">

    <input
      type="password"
      name="password"
      placeholder="Hasło administratora"
      required
      autofocus
    >
    <button type="submit">Zaloguj się</button>
  </form>

  <a href="../index.php" class="back">← wróć na stronę</a>
</div>

</body>
</html>
