<?php
// =========================
// TMP (HOME.PL HOTFIX)
// =========================
$tmpDir = dirname(__DIR__, 2) . '/tmp';
if (!is_dir($tmpDir)) {
  mkdir($tmpDir, 0700, true);
}
ini_set('upload_tmp_dir', $tmpDir);

// =========================
// AUTH
// =========================
require_once '../auth.php';
session_start();

// =========================
// KONFIG REVIEWS
// =========================
$section = 'reviews';
$baseDir = __DIR__ . '/../../dynamic-content';
$sectionDir = $baseDir . '/reviews';

if (!is_dir($sectionDir)) {
  die('Folder REVIEWS nie istnieje.');
}

// =========================
// ZMIENNE
// =========================
$editFile   = null;
$reviewData = null;

// =========================
// UPLOAD JSON
// =========================
if (isset($_POST['upload'], $_FILES['file'])) {
  $f = $_FILES['file'];

  if ($f['error'] !== UPLOAD_ERR_OK) {
    $uploadError = 'Błąd uploadu.';
  } else {
    $tmp  = $f['tmp_name'];
    $name = basename($f['name']);

    if (!preg_match('/^review-\d+\.json$/', $name)) {
      $uploadError = 'Dozwolone tylko review-X.json';
    } else {
      json_decode(file_get_contents($tmp));
      if (json_last_error() !== JSON_ERROR_NONE) {
        $uploadError = 'Niepoprawny JSON opinii.';
      }
    }

    // ZAPIS DO FOLDERU REVIEWS
    if (empty($uploadError)) {
      if (!move_uploaded_file($tmp, $sectionDir . '/' . $name)) {
        $uploadError = 'Nie można zapisać pliku w folderze REVIEWS (brak praw zapisu).';
      } else {
        header('Location: reviews-service.php?uploaded=1');
        exit;
      }
    }
  }
}

// =========================
// USUWANIE
// =========================
if (isset($_POST['delete'])) {
  $file = basename($_POST['delete']);
  $path = $sectionDir . '/' . $file;

  if (is_file($path)) {
    unlink($path);
    header('Location: reviews-service.php?deleted=1');
    exit;
  }
}

// =========================
// EDYCJA
// =========================
if (isset($_GET['edit'])) {
  $editFile = basename($_GET['edit']);
  $path = $sectionDir . '/' . $editFile;

  if (!preg_match('/^review-\d+\.json$/', $editFile)) {
    die('Nieprawidłowy plik opinii.');
  }

  if (!file_exists($path)) {
    die('Plik opinii nie istnieje.');
  }

  $reviewData = json_decode(file_get_contents($path), true);
  if (!is_array($reviewData)) {
    die('Niepoprawna struktura JSON.');
  }
}

// =========================
// ZAPIS
// =========================
if (isset($_POST['save_review'])) {
  $file = basename($_POST['file']);
  $path = $sectionDir . '/' . $file;

  $data = [
    'text'  => trim($_POST['text']),
    'stars' => (int)$_POST['stars'],
    'name'  => trim($_POST['name'])
  ];

  $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

  if ($json === false) {
    $error = 'Błąd zapisu JSON.';
  } else {
    copy($path, $path . '.bak');
    file_put_contents($path, $json);
    header('Location: reviews-service.php?edit=' . urlencode($file) . '&saved=1');
    exit;
  }
}

// =========================
// LISTA PLIKÓW
// =========================
$files = array_values(array_filter(
  scandir($sectionDir),
  fn($f) => !in_array($f, ['.','..'])
));
sort($files, SORT_NATURAL | SORT_FLAG_CASE);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>REVIEWS – panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
:root{
  --bg:#f6f2ee;
  --card:#ffffff;
  --accent:#47346a;
  --text:#333;
}

body{
  margin:0;
  min-height:100vh;
  background:var(--bg);
  font-family:'Lora', serif;
  padding:40px 24px;
  color:var(--text);
}

h2{ color:var(--accent); margin-bottom:20px; }

.notice{ color:green; margin-bottom:10px; }
.error{ color:#b00020; margin-bottom:10px; }

.layout{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:32px;
}

.card{
  background:var(--card);
  border-radius:18px;
  padding:24px;
  box-shadow:0 12px 30px rgba(0,0,0,.06);
}

.card h3{
  margin-top:0;
  color:var(--accent);
}

ul{ padding-left:18px; }

input, textarea{
  width:90%;
  padding:14px;
  border-radius:10px;
  border:1px solid #ccc;
  font-family:inherit;
}

textarea{ resize:vertical; }

label{ display:block; margin-top:14px; }

button{
  padding:10px 18px;
  border-radius:10px;
  border:none;
  background:var(--accent);
  color:#fff;
  cursor:pointer;
}
button:hover{ opacity:.9; }

.delete-btn{
  background:#ddd;
  color:#333;
  margin-left:6px;
}

.back{
  display:inline-block;
  margin-top:30px;
  text-decoration:none;
  color:var(--accent);
  font-weight:bold;
}

@media (max-width:900px){
  .layout{ grid-template-columns:1fr; }
}
</style>
</head>

<body>

<h2>REVIEWS – panel administracyjny</h2>

<?php foreach (['error','uploadError'] as $m): ?>
  <?php if (!empty($$m)): ?><div class="error"><?= htmlspecialchars($$m) ?></div><?php endif; ?>
<?php endforeach; ?>

<?php foreach (['saved','uploaded','deleted'] as $f): ?>
  <?php if (isset($_GET[$f])): ?><div class="notice">✔️ Operacja zakończona</div><?php endif; ?>
<?php endforeach; ?>

<div class="layout">

<!-- LEWA -->
<div class="card">
<h3>Pliki REVIEWS</h3>

<ul>
<?php foreach ($files as $f): ?>
<li>
  📄 <strong><?= htmlspecialchars($f) ?></strong><br>

  <a href="?edit=<?= urlencode($f) ?>">✏️ Edytuj</a>

  <form method="post" style="display:inline;">
    <button class="delete-btn"
      name="delete"
      value="<?= htmlspecialchars($f) ?>"
      onclick="return confirm('Usunąć opinię?')">🗑️</button>
  </form>
</li>
<?php endforeach; ?>
</ul>

<hr>

<form method="post" enctype="multipart/form-data">
  <input type="file" name="file" required>
  <br><br>
  <button name="upload">➕ Wgraj review-X.json</button>
</form>
</div>

<!-- PRAWA -->
<div class="card">

<?php if ($editFile && $reviewData): ?>
<h3>Edycja <?= htmlspecialchars($editFile) ?></h3>

<form method="post">
<input type="hidden" name="file" value="<?= htmlspecialchars($editFile) ?>">

<label>Autor
<input type="text" name="name" required
  value="<?= htmlspecialchars($reviewData['name']) ?>">
</label>

<label>Liczba gwiazdek (1–5)
<input type="number" name="stars" min="1" max="5" required
  value="<?= htmlspecialchars($reviewData['stars']) ?>">
</label>

<label>Treść opinii
<textarea name="text" rows="4" required><?= htmlspecialchars($reviewData['text']) ?></textarea>
</label>

<br>
<button name="save_review">💾 Zapisz opinię</button>
</form>

<?php else: ?>
<p>⬅️ Wybierz opinię z listy po lewej.</p>
<?php endif; ?>

</div>
</div>

<a class="back" href="../admin-panel.php">← wróć do wyboru sekcji</a>

</body>
</html>
