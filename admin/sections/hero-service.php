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
// KONFIG HERO
// =========================
$baseDir    = __DIR__ . '/../../dynamic-content';
$sectionDir = $baseDir . '/hero';
$jsonFile  = $sectionDir . '/hero-info.json';
$baseUrl   = '/dynamic-content/hero/';

if (!is_dir($sectionDir)) {
    die('Folder HERO nie istnieje.');
}

// =========================
// KONFIG UPLOADU
// =========================
$allowedImageTypes = ['image/png', 'image/jpeg', 'image/webp'];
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

        $isJson  = ($name === 'hero-info.json');
        $isImage = false;

        if (!$isJson) {
            $img = @getimagesize($tmp);
            if ($img !== false) {
                $isImage = in_array($img['mime'], $allowedImageTypes, true);
            }
        }

        if (!$isJson && !$isImage) {
            $uploadError = 'Dozwolone: obrazy (png, jpg, webp) lub hero-info.json';
        }

        if ($isJson && empty($uploadError)) {
            json_decode(file_get_contents($tmp), true);
            if (json_last_error() !== JSON_ERROR_NONE) {
                $uploadError = 'Niepoprawny JSON HERO.';
            }
        }

        if (empty($uploadError)) {
            if (!move_uploaded_file($tmp, $sectionDir . '/' . $name)) {
                $uploadError = 'Nie można zapisać pliku.';
            } else {
                header('Location: hero-service.php?uploaded=1');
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

    if ($file === 'hero-info.json') {
        $deleteError = 'Nie można usunąć hero-info.json.';
    } elseif (is_file($path)) {
        unlink($path);
        header('Location: hero-service.php?deleted=1');
        exit;
    }
}

// =========================
// WCZYTANIE HERO
// =========================
if (!file_exists($jsonFile)) {
    die('Brak hero-info.json');
}

$hero = json_decode(file_get_contents($jsonFile), true);
if (!is_array($hero)) {
    die('Niepoprawna struktura hero-info.json');
}

// =========================
// ZAPIS HERO
// =========================
if (isset($_POST['save_hero'])) {

    $data = [
        'image1' => trim($_POST['image1']),
        'image2' => trim($_POST['image2']),
        'text'   => trim($_POST['text'])
    ];

    $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    if ($json === false) {
        $error = 'Błąd zapisu JSON.';
    } else {
        copy($jsonFile, $jsonFile . '.bak');
        file_put_contents($jsonFile, $json);
        header('Location: hero-service.php?saved=1');
        exit;
    }
}

// =========================
// LISTA PLIKÓW
// =========================
$files = array_values(array_filter(
    scandir($sectionDir),
    fn($f) => !in_array($f, ['.', '..'])
));
sort($files, SORT_NATURAL | SORT_FLAG_CASE);
?>

<!DOCTYPE html>
<html lang="pl">
<head>
<meta charset="UTF-8">
<title>HERO – panel</title>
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

.card h3{ margin-top:0; color:var(--accent); }

ul{ padding-left:18px; }

img{
  max-width:160px;
  margin-top:10px;
  border-radius:8px;
  border:1px solid #ddd;
}

textarea, input[type="text"]{
  width:90%;
  padding:14px;
  border-radius:10px;
  border:1px solid #ccc;
  font-family:inherit;
}

textarea{ min-height:120px; resize:vertical; }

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

<h2>HERO – panel administracyjny</h2>

<?php foreach (['error','uploadError','deleteError'] as $m): ?>
  <?php if (!empty($$m)): ?><div class="error"><?= htmlspecialchars($$m) ?></div><?php endif; ?>
<?php endforeach; ?>

<?php foreach (['saved','uploaded','deleted'] as $f): ?>
  <?php if (isset($_GET[$f])): ?><div class="notice">✔️ Operacja zakończona</div><?php endif; ?>
<?php endforeach; ?>

<div class="layout">

<!-- LEWA -->
<div class="card">
<h3>Pliki HERO</h3>

<ul>
<?php foreach ($files as $f): ?>
<li>
  <strong><?= htmlspecialchars($f) ?></strong>

  <?php if (preg_match('/\.(png|jpe?g|webp)$/i', $f)): ?>
    <br><img src="<?= $baseUrl.htmlspecialchars($f) ?>">
  <?php endif; ?>

  <?php if ($f !== 'hero-info.json'): ?>
    <form method="post" style="display:inline;">
      <button class="delete-btn" name="delete" value="<?= htmlspecialchars($f) ?>"
        onclick="return confirm('Usunąć plik?')">🗑️</button>
    </form>
  <?php endif; ?>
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
<h3>Edycja HERO</h3>

<form method="post">

<label>Plik obrazu 1
<input type="text" name="image1" value="<?= htmlspecialchars($hero['image1'] ?? '') ?>">
</label>

<?php if (!empty($hero['image1']) && file_exists($sectionDir.'/'.$hero['image1'])): ?>
  <img src="<?= $baseUrl.htmlspecialchars($hero['image1']) ?>">
<?php endif; ?>

<label>Plik obrazu 2
<input type="text" name="image2" value="<?= htmlspecialchars($hero['image2'] ?? '') ?>">
</label>

<?php if (!empty($hero['image2']) && file_exists($sectionDir.'/'.$hero['image2'])): ?>
  <img src="<?= $baseUrl.htmlspecialchars($hero['image2']) ?>">
<?php endif; ?>

<label>Tekst HERO
<textarea name="text"><?= htmlspecialchars($hero['text'] ?? '') ?></textarea>
</label>

<button name="save_hero">💾 Zapisz HERO</button>
</form>

</div>
</div>

<a class="back" href="../admin-panel.php">← wróć do wyboru sekcji</a>

</body>
</html>
