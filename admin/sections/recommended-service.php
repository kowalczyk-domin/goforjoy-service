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
// KONFIG RECOMMENDED
// =========================
$section = 'recommended';
$baseDir = __DIR__ . '/../../dynamic-content';
$sectionDir = $baseDir . '/recommended';
$baseUrl = '/dynamic-content/recommended/';

if (!is_dir($sectionDir)) {
  die('Folder RECOMMENDED nie istnieje.');
}

// =========================
// ZMIENNE
// =========================
$editFile = null;
$recData  = null;

// =========================
// KONFIG UPLOADU
// =========================
$allowedImageTypes = ['image/png','image/jpeg','image/webp'];
$maxSize = 2 * 1024 * 1024;

// =========================
// UPLOAD
// =========================
if (isset($_POST['upload'], $_FILES['file'])) {
  $f = $_FILES['file'];

  if ($f['error'] !== UPLOAD_ERR_OK) {
    $uploadError = 'Błąd uploadu.';
  } elseif ($f['size'] > $maxSize) {
    $uploadError = 'Plik za duży (max 2MB).';
  } else {
    $tmp  = $f['tmp_name'];
    $name = basename($f['name']);

    $isJson  = preg_match('/^rec-\d+-info\.json$/', $name);
    $isImage = false;

    // Obrazy – getimagesize (pewne na home.pl)
    if (!$isJson) {
      $img = @getimagesize($tmp);
      if ($img !== false) {
        $isImage = in_array($img['mime'], $allowedImageTypes, true);
      }
    }

    if (!$isImage && !$isJson) {
      $uploadError = 'Dozwolone: obrazy (png, jpg, webp) lub rec-X-info.json';
    }

    // Walidacja JSON
    if ($isJson && empty($uploadError)) {
      json_decode(file_get_contents($tmp));
      if (json_last_error() !== JSON_ERROR_NONE) {
        $uploadError = 'Niepoprawny JSON.';
      }
    }

    // ZAPIS DO FOLDERU RECOMMENDED
    if (empty($uploadError)) {
      if (!move_uploaded_file($tmp, $sectionDir . '/' . $name)) {
        $uploadError = 'Nie można zapisać pliku w folderze RECOMMENDED (brak praw zapisu).';
      } else {
        header('Location: recommended-service.php?uploaded=1');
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
    header('Location: recommended-service.php?deleted=1');
    exit;
  }
}

// =========================
// EDYCJA
// =========================
if (isset($_GET['edit'])) {
  $editFile = basename($_GET['edit']);
  $path = $sectionDir . '/' . $editFile;

  if (!preg_match('/^rec-\d+-info\.json$/', $editFile)) {
    die('Nieprawidłowy plik RECOMMENDED.');
  }

  if (!file_exists($path)) {
    die('Plik nie istnieje.');
  }

  $recData = json_decode(file_get_contents($path), true);
  if (!is_array($recData)) {
    die('Niepoprawna struktura JSON.');
  }
}

// =========================
// ZAPIS
// =========================
if (isset($_POST['save_rec'])) {
  $file = basename($_POST['file']);
  $path = $sectionDir . '/' . $file;

  $data = [
    'title' => trim($_POST['title']),
    'text1' => trim($_POST['text1']),
    'text2' => trim($_POST['text2']),
    'image' => trim($_POST['image'])
  ];

  $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

  if ($json === false) {
    $error = 'Błąd zapisu JSON.';
  } else {
    copy($path, $path . '.bak');
    file_put_contents($path, $json);
    header('Location: recommended-service.php?edit=' . urlencode($file) . '&saved=1');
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
<title>RECOMMENDED – panel</title>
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

img{
  max-width:160px;
  margin-top:10px;
  border-radius:8px;
  border:1px solid #ddd;
}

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

<h2>RECOMMENDED – panel administracyjny</h2>

<?php foreach (['error','uploadError'] as $m): ?>
  <?php if (!empty($$m)): ?><div class="error"><?= htmlspecialchars($$m) ?></div><?php endif; ?>
<?php endforeach; ?>

<?php foreach (['saved','uploaded','deleted'] as $f): ?>
  <?php if (isset($_GET[$f])): ?><div class="notice">✔️ Operacja zakończona</div><?php endif; ?>
<?php endforeach; ?>

<div class="layout">

<!-- LEWA -->
<div class="card">
<h3>Pliki RECOMMENDED</h3>

<ul>
<?php foreach ($files as $f): ?>
<li>
  <strong><?= htmlspecialchars($f) ?></strong>

  <?php if (preg_match('/\.(png|jpe?g|webp)$/i', $f)): ?>
    <br><img src="<?= $baseUrl.htmlspecialchars($f) ?>">
  <?php endif; ?>

  <?php if (preg_match('/^rec-\d+-info\.json$/', $f)): ?>
    <br><a href="?edit=<?= urlencode($f) ?>">✏️ Edytuj</a>
  <?php endif; ?>

  <form method="post" style="display:inline;">
    <button class="delete-btn" name="delete" value="<?= htmlspecialchars($f) ?>"
      onclick="return confirm('Usunąć plik?')">🗑️</button>
  </form>
</li>
<?php endforeach; ?>
</ul>

<hr>

<form method="post" enctype="multipart/form-data">
  <input type="file" name="file" required>
  <br><br>
  <button name="upload">➕ Wgraj plik</button>
</form>
</div>

<!-- PRAWA -->
<div class="card">

<?php if ($editFile && $recData): ?>
<h3>Edycja <?= htmlspecialchars($editFile) ?></h3>

<form method="post">
<input type="hidden" name="file" value="<?= htmlspecialchars($editFile) ?>">

<label>Tytuł
<input type="text" name="title" required value="<?= htmlspecialchars($recData['title']) ?>">
</label>

<label>Tekst 1
<textarea name="text1" rows="4"><?= htmlspecialchars($recData['text1']) ?></textarea>
</label>

<label>Tekst 2
<textarea name="text2" rows="4"><?= htmlspecialchars($recData['text2']) ?></textarea>
</label>

<label>Obraz
<input type="text" name="image" value="<?= htmlspecialchars($recData['image']) ?>">
</label>

<?php if (!empty($recData['image']) && file_exists($sectionDir.'/'.$recData['image'])): ?>
  <img src="<?= $baseUrl.htmlspecialchars($recData['image']) ?>">
<?php endif; ?>

<br>
<button name="save_rec">💾 Zapisz</button>
</form>

<?php else: ?>
<p>⬅️ Wybierz plik RECOMMENDED z listy po lewej.</p>
<?php endif; ?>

</div>
</div>

<a class="back" href="../admin-panel.php">← wróć do wyboru sekcji</a>

</body>
</html>
