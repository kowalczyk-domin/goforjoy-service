<?php

$folder = __DIR__ . '/../dynamic-content/products';
$extensions = ['png','jpg','jpeg','webp','svg'];

$data = [];

// 1️⃣ Pobieramy wszystkie JSON-y produktów
$jsonFiles = glob($folder . '/product-*-info.json');

// sortowanie naturalne: product-1, product-2, product-10
sort($jsonFiles, SORT_NATURAL);

foreach ($jsonFiles as $jsonPath) {

    // product-3-info.json → 3
    if (!preg_match('/product-(\d+)-info\.json$/', $jsonPath, $m)) {
        continue;
    }

    $index = $m[1];

    // 2️⃣ Odczyt JSON
    $json = json_decode(file_get_contents($jsonPath), true);
    if (!is_array($json)) {
        continue;
    }

    // 3️⃣ Szukamy obrazu (opcjonalnie)
    $imageFile = null;

    foreach ($extensions as $ext) {
        $test = "$folder/product-$index.$ext";
        if (file_exists($test)) {
            $imageFile = "product-$index.$ext";
            break;
        }
    }

    // 4️⃣ Składamy rekord
    $data[] = [
        'name'        => $json['name'] ?? '',
        'description' => $json['description'] ?? '',
        'price'       => $json['price'] ?? '',
        'image'       => $json['image'] ?? $imageFile ?? ''
    ];
}

header('Content-Type: application/json; charset=utf-8');
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
