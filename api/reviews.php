<?php

$folder = __DIR__ . "/../dynamic-content/reviews";
$index = 1;
$data = [];

while (true) {

    $jsonPath = "$folder/review-$index.json";

    if (!file_exists($jsonPath)) break;

    $json = json_decode(file_get_contents($jsonPath), true);

    if ($json) {
        $data[] = [
            "text"  => $json["text"]  ?? "",
            "stars" => $json["stars"] ?? 5,
            "name"  => $json["name"]  ?? "Anonim"
        ];
    }

    $index++;
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
