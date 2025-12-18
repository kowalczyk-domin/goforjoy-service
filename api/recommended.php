<?php

$folder = __DIR__ . "/../dynamic-content/recommended";
$extensions = ["png", "jpg", "jpeg", "svg"];

$data = [];
$index = 1;

while (true) {

    $imageFile = null;

    foreach ($extensions as $ext) {
        $test = "$folder/rec-$index.$ext";
        if (file_exists($test)) {
            $imageFile = "rec-$index.$ext";
            break;
        }
    }

    $jsonPath = "$folder/rec-$index-info.json";

    // jeśli nie ma ani obrazu ani JSON → koniec
    if (!$imageFile && !file_exists($jsonPath)) {
        break;
    }

    // jeśli JSON nie istnieje → pomijamy
    if (!file_exists($jsonPath)) {
        $index++;
        continue;
    }

    $json = json_decode(file_get_contents($jsonPath), true);
    if (!$json) {
        $index++;
        continue;
    }

    if (!isset($json["image"]) && $imageFile) {
        $json["image"] = $imageFile;
    }

    $data[] = [
        "title" => $json["title"] ?? "",
        "text1" => $json["text1"] ?? "",
        "text2" => $json["text2"] ?? "",
        "image" => $json["image"] ?? ""
    ];

    $index++;
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
