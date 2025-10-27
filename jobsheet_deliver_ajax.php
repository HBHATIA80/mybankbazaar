<?php
require 'db.php';
if(session_status()==PHP_SESSION_NONE) session_start();
header('Content-Type: application/json');

if(!isset($_SESSION['user'])){ echo json_encode(['status'=>'error']); exit; }

$id = $_POST['id'];
$name = $_POST['name'];
$mobile = $_POST['mobile'];
$user = $_SESSION['user'];

$pdo->prepare("UPDATE jobsheets SET delivered_to_name=?,delivered_to_mobile=?,status='delivered',updated_by=? WHERE id=?")
->execute([$name,$mobile,$user['id'],$id]);
echo json_encode(['status'=>'success']);
