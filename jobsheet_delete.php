<?php
require 'db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['user']) || $_SESSION['user']['role']!=='admin') exit('Not allowed');

$id = $_POST['id'];
$stmt = $pdo->prepare("DELETE FROM jobsheets WHERE id=?");
$stmt->execute([$id]);
echo json_encode(['status'=>'success']);
