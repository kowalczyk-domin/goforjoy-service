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
// KONFIG COOPERATION
// =========================
$section = 'cooperation';
$baseDir = __DIR__ . '/../../dynamic-content';
$sectionDir = $baseDir . '/cooperation';
$baseUrl = '/dynamic-content/cooperation/';

if (!is_dir($sectionDir)) {
  die('Folder COOPERATION nie istnieje.');
}

// =========================
// ZMIENNE
// =========================
$editFile = null;
$data = null;
$isMainContent = false;

// =========================
// KONFIG UPLOADU
// =========================
$allowedImageTypes = ['image/png','image/jpeg','image/webp'];
$maxSize = 2 * 1024 * 1024;

// =========================
// UPLOAD
// =========================
if (isset($_POST['upload'], $_FILES['file'])) {
  $file = $_FILES['file'];

  if ($file['error'] !== UPLOAD_ERR_OK) {
    $uploadError = 'Błąd uploadu.';
  } elseif ($file['size'] > $maxSize) {
    $uploadError = 'Plik za duży (max 2MB).';
  } else {
    $tmp  = $file['tmp_name'];
    $name = basename($file['name']);

    $isJson  = preg_match('/^(coop-\d+-info|coop-main-content)\.json$/', $name);
    $isImage = false;

    // Obrazy – getimagesize (pewne na home.pl)
    if (!$isJson) {
      $img = @getimagesize($tmp);
      if ($img !== false) {
        $isImage = in_array($img['mime'], $allowedImageTypes, true);
      }
    }

    if (!$isImage && !$isJson) {
      $uploadError = 'Dozwolone: obrazy (png, jpg, webp) lub coop-*.json';
    }

    // Walidacja JSON
    if ($isJson && empty($uploadError)) {
      json_decode(file_get_contents($tmp));
      if (json_last_error() !== JSON_ERROR_NONE) {
        $uploadError = 'Niepoprawny JSON.';
      }
    }

    // ZAPIS DO FOLDERU COOPERATION
    if (empty($uploadError)) {
      if (!move_uploaded_file($tmp, $sectionDir . '/' . $name)) {
        $uploadError = 'Nie można zapisać pliku w folderze COOPERATION (brak praw zapisu).';
      } else {
        header('Location: coop-service.php?uploaded=1');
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

  //if (in_array($file, ['coop-main.png','pointer.png','coop-main-content.json'], true)) {
    if (in_array($file, [], true)) {

    $error = 'Nie można usunąć pliku globalnego.';
  } else {
    $path = $sectionDir . '/' . $file;
    if (is_file($path)) {
      unlink($path);
      header('Location: coop-service.php?deleted=1');
      exit;
    }
  }
}

// =========================
// EDYCJA
// =========================
if (isset($_GET['edit'])) {
  $editFile = basename($_GET['edit']);
  $path = $sectionDir . '/' . $editFile;

  if (!preg_match('/^(coop-\d+-info|coop-main-content)\.json$/', $editFile)) {
    die('Nieprawidłowy plik.');
  }

  if (!file_exists($path)) {
    die('Plik nie istnieje.');
  }

  $data = json_decode(file_get_contents($path), true);
  if (!is_array($data)) {
    die('Niepoprawny JSON.');
  }

  $isMainContent = ($editFile === 'coop-main-content.json');
}

// =========================
// ZAPIS
// =========================
if (isset($_POST['save_coop'])) {
  $file = basename($_POST['file']);
  $path = $sectionDir . '/' . $file;

  if ($file === 'coop-main-content.json') {
    $data = [
      'intro' => trim($_POST['intro']),
      'mainImage' => trim($_POST['mainImage']),
      'reasons' => $_POST['reasons'],
      'contact' => $_POST['contact']
    ];
  } else {
    $data = [
      'title' => trim($_POST['title']),
      'text'  => trim($_POST['text']),
      'image' => trim($_POST['image'])
    ];
  }

  $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
  if ($json === false) {
    $error = 'Błąd zapisu JSON.';
  } else {
    copy($path, $path . '.bak');
    file_put_contents($path, $json);
    header('Location: coop-service.php?edit=' . urlencode($file) . '&saved=1');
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
<title>COOPERATION – panel</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<style>
/* (CSS BEZ ZMIAN) */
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
.card h3{ margin-top:0; color:var(--accent); }
ul{ padding-left:18px; }

img{
  max-width:200px;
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

label{ display:block; margin-top:14px; }

fieldset{
  border:1px dashed #ccc;
  border-radius:10px;
  padding:14px;
  margin-bottom:12px;
}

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

.info{
  background:#f0ece7;
  border-left:4px solid var(--accent);
  padding:14px;
  border-radius:10px;
  margin-bottom:20px;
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

<h2>COOPERATION – panel administracyjny</h2>

<div class="info">
<strong>ℹ️ Informacja</strong><br>
coop-main.png – zdjęcie główne<br>
pointer.png – ikony punktów<br>
coop-main-content.json – treść główna sekcji
</div>

<?php foreach (['error','uploadError'] as $m): ?>
  <?php if (!empty($$m)): ?><div class="error"><?= htmlspecialchars($$m) ?></div><?php endif; ?>
<?php endforeach; ?>

<?php foreach (['saved','uploaded','deleted'] as $f): ?>
  <?php if (isset($_GET[$f])): ?><div class="notice">✔️ Operacja zakończona</div><?php endif; ?>
<?php endforeach; ?>

<div class="layout">

<!-- LEWA -->
<div class="card">
<h3>Pliki sekcji</h3>
<ul>
<?php foreach ($files as $f): ?>
<li>
  <strong><?= htmlspecialchars($f) ?></strong>

  <?php if (preg_match('/\.(png|jpe?g|webp)$/i', $f)): ?>
    <br><img src="<?= $baseUrl . htmlspecialchars($f) ?>">
  <?php endif; ?>

  <?php if (preg_match('/\.json$/', $f)): ?>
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

<?php if ($editFile && $data): ?>
<h3>Edycja <?= htmlspecialchars($editFile) ?></h3>

<form method="post">
<input type="hidden" name="file" value="<?= htmlspecialchars($editFile) ?>">

<?php if ($isMainContent): ?>

<label>Intro
<textarea name="intro" rows="4"><?= htmlspecialchars($data['intro']) ?></textarea>
</label>

<label>Główne zdjęcie
<input name="mainImage" value="<?= htmlspecialchars($data['mainImage']) ?>">
</label>

<?php if (!empty($data['mainImage']) && file_exists($sectionDir.'/'.$data['mainImage'])): ?>
  <img src="<?= $baseUrl . htmlspecialchars($data['mainImage']) ?>">
<?php endif; ?>

<hr><h4>Powody współpracy</h4>

<?php foreach ($data['reasons'] as $i => $r): ?>
<fieldset>
  <input type="hidden" name="reasons[<?= $i ?>][icon]" value="<?= htmlspecialchars($r['icon']) ?>">
  <label>Pogrubienie
    <input name="reasons[<?= $i ?>][strong]" value="<?= htmlspecialchars($r['strong']) ?>">
  </label>
  <label>Opis
    <textarea name="reasons[<?= $i ?>][text]" rows="2"><?= htmlspecialchars($r['text']) ?></textarea>
  </label>
</fieldset>
<?php endforeach; ?>

<hr><h4>Sekcja kontakt</h4>

<label>Tytuł
<input name="contact[title]" value="<?= htmlspecialchars($data['contact']['title']) ?>">
</label>

<label>Tekst
<textarea name="contact[text]" rows="3"><?= htmlspecialchars($data['contact']['text']) ?></textarea>
</label>

<label>Zakończenie
<textarea name="contact[ending]" rows="2"><?= htmlspecialchars($data['contact']['ending']) ?></textarea>
</label>

<?php else: ?>

<label>Tytuł
<input name="title" value="<?= htmlspecialchars($data['title']) ?>">
</label>

<label>Opis
<textarea name="text" rows="5"><?= htmlspecialchars($data['text']) ?></textarea>
</label>

<label>Obraz
<input name="image" value="<?= htmlspecialchars($data['image']) ?>">
</label>

<?php if (!empty($data['image']) && file_exists($sectionDir.'/'.$data['image'])): ?>
  <img src="<?= $baseUrl . htmlspecialchars($data['image']) ?>">
<?php endif; ?>

<?php endif; ?>

<br>
<button name="save_coop">💾 Zapisz</button>
</form>

<?php else: ?>
<p>⬅️ Wybierz plik do edycji</p>
<?php endif; ?>

</div>
</div>

<a class="back" href="../admin-panel.php">← wróć do wyboru sekcji</a>

</body>
</html>
