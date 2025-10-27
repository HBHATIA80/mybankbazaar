<?php
require 'db.php';
header('Content-Type: application/json');
$q = $_GET['q'] ?? '';
$data = $pdo->prepare("SELECT DISTINCT brand as name FROM jobsheets WHERE brand LIKE ? LIMIT 10");
$data->execute(["%$q%"]);
echo json_encode($data->fetchAll());
