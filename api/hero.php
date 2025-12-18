<?php

$folder = __DIR__ . "/../dynamic-content/hero";
$jsonPath = "$folder/hero-info.json";

$data = [];

if (file_exists($jsonPath)) {
    $data = json_decode(file_get_contents($jsonPath), true);
}

header("Content-Type: application/json; charset=utf-8");
echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
