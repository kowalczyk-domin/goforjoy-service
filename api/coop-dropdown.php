<?php

$folder = __DIR__ . "/../dynamic-content/cooperation";
$extensions = ["png", "jpg", "jpeg", "svg"];

$data = [];
$index = 1;

while (true) {

    // A) SZUKAMY OBRAZU product-{n}.{ext}
    $imageFile = null;

    foreach ($extensions as $ext) {
        $test = "$folder/coop-$index.$ext";
        if (file_exists($test)) {
            $imageFile = "coop-$index.$ext";
            break;
        }
    }

    // jeśli nie ma obrazu → koniec produktów
    if (!$imageFile) {
        break;
    }

    // B) SZUKAMY JSON product-{n}-info.json
    $jsonPath = "$folder/coop-$index-info.json";

    if (!file_exists($jsonPath)) {
        $index++;
        continue; // pomijamy obiekt jeśli brak json
    }

    // C) ODCZYT JSON
    $json = json_decode(file_get_contents($jsonPath), true);

    if (!$json) {
        $index++;
        continue;
    }

    // D) JEŚLI JSON nie ma pola "image", to je dopisujemy
    if (!isset($json["image"])) {
        $json["image"] = $imageFile;
    }

    $data[] = [
        "title" => $json["title"] ?? "",
        "text"  => $json["text"] ?? "",
        "image" => $json["image"]
    ];

    $index++;
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
