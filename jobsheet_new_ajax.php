<?php
require 'db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['user'])) exit(json_encode(['status'=>'error','message'=>'Not logged in']));

$user = $_SESSION['user'];

$customer_name = strtoupper($_POST['customer_name']);
$customer_mobile = $_POST['customer_mobile'];
$brand = strtoupper($_POST['brand']);
$model = strtoupper($_POST['model']);
$fault = strtoupper($_POST['fault']);
$description = strtoupper($_POST['description']);
$expected_price = $_POST['expected_price'];
$technician_id = $_POST['technician_id'];

// Generate unique ref DDMMyy + 3-digit sequence
$today = date('dmy');
$stmt = $pdo->prepare("SELECT ref FROM jobsheets WHERE ref LIKE ? ORDER BY id DESC LIMIT 1");
$stmt->execute([$today.'%']);
$last = $stmt->fetchColumn();
$seq = $last ? (int)substr($last,-3)+1 : 1;
$ref = $today . str_pad($seq,3,'0',STR_PAD_LEFT);

try{
    $stmt = $pdo->prepare("INSERT INTO jobsheets (ref,customer_name,customer_mobile,brand,model,fault,description,expected_price,technician_id,created_by) VALUES (?,?,?,?,?,?,?,?,?,?)");
    $stmt->execute([$ref,$customer_name,$customer_mobile,$brand,$model,$fault,$description,$expected_price,$technician_id,$user['id']]);
    echo json_encode(['status'=>'success','message'=>"Jobsheet $ref created successfully"]);
}catch(PDOException $e){
    echo json_encode(['status'=>'error','message'=>"DB Error: ".$e->getMessage()]);
}
