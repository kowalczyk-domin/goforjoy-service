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
// KONFIG PRODUCTS
// =========================
$section = 'products';
$baseDir = __DIR__ . '/../../dynamic-content';
$sectionDir = $baseDir . '/products';
$baseUrl = '/dynamic-content/products/';

if (!is_dir($sectionDir)) {
  die('Folder PRODUCTS nie istnieje.');
}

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

    $isJson  = preg_match('/^product-\d+-info\.json$/', $name);
    $isImage = false;

    // Obrazy – getimagesize (pewne na home.pl)
    if (!$isJson) {
      $img = @getimagesize($tmp);
      if ($img !== false) {
        $isImage = in_array($img['mime'], $allowedImageTypes, true);
      }
    }

    if (!$isImage && !$isJson) {
      $uploadError = 'Dozwolone: obrazy (png, jpg, webp) lub product-X-info.json';
    }

    // Walidacja JSON produktu
    if ($isJson && empty($uploadError)) {
      json_decode(file_get_contents($tmp));
      if (json_last_error() !== JSON_ERROR_NONE) {
        $uploadError = 'Niepoprawny JSON produktu.';
      }
    }

    // ZAPIS DO FOLDERU PRODUCTS
    if (empty($uploadError)) {
      if (!move_uploaded_file($tmp, $sectionDir . '/' . $name)) {
        $uploadError = 'Nie można zapisać pliku w folderze PRODUCTS (brak praw zapisu).';
      } else {
        header('Location: products-service.php?uploaded=1');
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
    header('Location: products-service.php?deleted=1');
    exit;
  }
}

// =========================
// EDYCJA
// =========================
$editFile = isset($_GET['edit']) ? basename($_GET['edit']) : null;
$product  = null;

if ($editFile) {
  if (!preg_match('/^product-\d+-info\.json$/', $editFile)) {
    die('Nieprawidłowy plik produktu.');
  }

  $path = $sectionDir . '/' . $editFile;
  if (!file_exists($path)) {
    die('Plik produktu nie istnieje.');
  }

  $product = json_decode(file_get_contents($path), true);
  if (!is_array($product)) {
    die('Niepoprawna struktura JSON.');
  }
}

// =========================
// ZAPIS
// =========================
if (isset($_POST['save_product'])) {
  $file = basename($_POST['file']);
  $path = $sectionDir . '/' . $file;

  $data = [
    'name'        => trim($_POST['name']),
    'price'       => trim($_POST['price']),
    'description' => trim($_POST['description']),
    'image'       => trim($_POST['image'])
  ];

  $json = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

  if ($json === false) {
    $error = 'Błąd zapisu JSON.';
  } else {
    copy($path, $path . '.bak');
    file_put_contents($path, $json);
    header('Location: products-service.php?edit=' . urlencode($file) . '&saved=1');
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
<title>PRODUCTS – panel</title>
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

<h2>PRODUCTS – panel administracyjny</h2>

<?php foreach (['error','uploadError'] as $m): ?>
  <?php if (!empty($$m)): ?><div class="error"><?= htmlspecialchars($$m) ?></div><?php endif; ?>
<?php endforeach; ?>

<?php foreach (['saved','uploaded','deleted'] as $f): ?>
  <?php if (isset($_GET[$f])): ?><div class="notice">✔️ Operacja zakończona</div><?php endif; ?>
<?php endforeach; ?>

<div class="layout">

<!-- LEWA -->
<div class="card">
<h3>Pliki PRODUCTS</h3>

<ul>
<?php foreach ($files as $f): ?>
<li>
  <strong><?= htmlspecialchars($f) ?></strong>

  <?php if (preg_match('/\.(png|jpe?g|webp)$/i', $f)): ?>
    <br><img src="<?= $baseUrl.htmlspecialchars($f) ?>">
  <?php endif; ?>

  <?php if (preg_match('/^product-\d+-info\.json$/', $f)): ?>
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

<?php if ($editFile && $product): ?>
<h3>Edycja <?= htmlspecialchars($editFile) ?></h3>

<form method="post">
<input type="hidden" name="file" value="<?= htmlspecialchars($editFile) ?>">

<label>Nazwa
<input type="text" name="name" required value="<?= htmlspecialchars($product['name']) ?>">
</label>

<label>Cena
<input type="text" name="price" required value="<?= htmlspecialchars($product['price']) ?>">
</label>

<label>Opis
<textarea name="description"><?= htmlspecialchars($product['description']) ?></textarea>
</label>

<label>Plik obrazu
<input type="text" name="image" value="<?= htmlspecialchars($product['image']) ?>">
</label>

<?php if (!empty($product['image']) && file_exists($sectionDir.'/'.$product['image'])): ?>
  <p><strong>Podgląd:</strong><br>
  <img src="<?= $baseUrl.htmlspecialchars($product['image']) ?>"></p>
<?php endif; ?>

<button name="save_product">💾 Zapisz produkt</button>
</form>

<?php else: ?>
<p>⬅️ Wybierz produkt z listy po lewej.</p>
<?php endif; ?>

</div>
</div>

<a class="back" href="../admin-panel.php">← wróć do wyboru sekcji</a>

</body>
</html>
