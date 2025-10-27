<?php
require 'db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['user'])) exit('Not logged in');

$id = $_POST['id'];
$status = $_POST['status'];
$user = $_SESSION['user'];

$stmt = $pdo->prepare("UPDATE jobsheets SET status=?, updated_by=? WHERE id=?");
$stmt->execute([$status, $user['id'], $id]);
echo json_encode(['status'=>'success']);
