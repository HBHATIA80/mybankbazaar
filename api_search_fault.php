<?php
require 'db.php';
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';
if(!$q) { echo json_encode([]); exit; }

$stmt = $pdo->prepare("SELECT DISTINCT fault as name FROM jobsheets WHERE fault LIKE ? LIMIT 10");
$stmt->execute(["%$q%"]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
