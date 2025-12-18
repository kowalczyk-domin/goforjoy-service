<?php
$path = __DIR__ . "/../dynamic-content/cooperation/coop-main-content.json";

header("Content-Type: application/json; charset=utf-8");

if (file_exists($path)) {
    echo file_get_contents($path);
} else {
    echo json_encode(["error" => "Brak coop-content.json"]);
}
