<?php
require 'db.php';
header('Content-Type: application/json');

$q = $_GET['q'] ?? '';
if(!$q) { echo json_encode([]); exit; }

$stmt = $pdo->prepare("SELECT DISTINCT customer_name as name, customer_mobile as mobile FROM jobsheets WHERE customer_name LIKE ? OR customer_mobile LIKE ? LIMIT 10");
$stmt->execute(["%$q%","%$q%"]);
echo json_encode($stmt->fetchAll(PDO::FETCH_ASSOC));
