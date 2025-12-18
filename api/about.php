<?php

$folder = __DIR__ . "/../dynamic-content/about";

// GŁÓWNE ZDJĘCIE
$mainImage = "about-us.png";
if (!file_exists("$folder/$mainImage")) {
    $mainImage = null;
}

$paragraphs = [];
$index = 1;

while (true) {
    $jsonPath = "$folder/about-$index-info.json";

    if (!file_exists($jsonPath)) break;

    $data = json_decode(file_get_contents($jsonPath), true);

    if ($data) {
        // upewniamy się, że obrazek istnieje
        if (!empty($data["icon"]) && file_exists("$folder/" . $data["icon"])) {
            $data["icon"] = $data["icon"];
        } else {
            $data["icon"] = null;
        }

        $paragraphs[] = $data;
    }

    $index++;
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode([
    "image" => $mainImage,
    "paragraphs" => $paragraphs
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
