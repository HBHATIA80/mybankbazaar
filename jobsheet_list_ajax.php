<?php
require 'db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
$user = $_SESSION['user'];

$search = $_GET['search'] ?? '';
$tech = $_GET['technician'] ?? '';
$status = $_GET['status'] ?? '';

// Build query
$sql = "SELECT j.*, u.name AS tech_name FROM jobsheets j LEFT JOIN users u ON j.technician_id=u.id WHERE 1";
$params = [];

if($search){
    $sql .= " AND (customer_name LIKE ? OR customer_mobile LIKE ? OR brand LIKE ? OR model LIKE ? OR fault LIKE ?)";
    for($i=0;$i<5;$i++) $params[] = "%$search%";
}
if($tech){
    $sql .= " AND technician_id=?";
    $params[] = $tech;
}
if($status){
    $sql .= " AND status=?";
    $params[] = $status;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

// Output table
echo '<table class="table table-sm table-bordered table-striped table-small">';
echo '<tr><th>Ref</th><th>Customer</th><th>Mobile</th><th>Brand</th><th>Model</th><th>Fault</th><th>Price</th><th>Technician</th><th>Status</th><th>Actions</th></tr>';

foreach($rows as $r){
    $disable = ($r['status']=='delivered') ? 'disabled' : '';
    echo '<tr>';
    echo '<td>'.$r['ref'].'</td>';
    echo '<td>'.htmlspecialchars($r['customer_name']).'</td>';
    echo '<td>'.$r['customer_mobile'].'</td>';
    echo '<td>'.$r['brand'].'</td>';
    echo '<td>'.$r['model'].'</td>';
    echo '<td>'.$r['fault'].'</td>';
    echo '<td>'.$r['expected_price'].'</td>';
    echo '<td>'.$r['tech_name'].'</td>';
    echo '<td>';
    echo '<select class="form-select form-select-sm statusSelect" data-id="'.$r['id'].'" '.$disable.'>';
    $statuses = ['created'=>'Created','in_progress'=>'In Progress','delivered'=>'Delivered','return_no_repair'=>'Return No Repair'];
    foreach($statuses as $k=>$v){
        $sel = ($r['status']==$k) ? 'selected' : '';
        echo "<option value='$k' $sel>$v</option>";
    }
    echo '</select>';
    echo '</td>';
    echo '<td>';
    if($user['role']=='admin') echo '<button class="btn btn-sm btn-danger deleteBtn" data-id="'.$r['id'].'" '.$disable.'>Delete</button>';
    echo '</td>';
    echo '</tr>';
}
echo '</table>';
