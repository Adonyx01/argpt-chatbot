<?php
require_once __DIR__ . "/MiniIA.php";

header("Content-Type: application/json; charset=UTF-8");

$data = json_decode(file_get_contents("php://input"), true);
$data = is_array($data) ? $data : [];

$message = $data["message"] ?? "";

$ia = new MiniIA();
$reponse = $ia->repondre($message);

echo json_encode([
    "ia" => $reponse
], JSON_UNESCAPED_UNICODE);

exit;
