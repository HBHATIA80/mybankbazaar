<?php
require 'db.php';
if(session_status()===PHP_SESSION_NONE) session_start();
if(!isset($_SESSION['user'])) header('Location: index.php');

$user = $_SESSION['user'];
$technicians = $pdo->query("SELECT id,name FROM users WHERE role='technician'")->fetchAll();
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
.card-small{padding:.5rem;margin-bottom:1rem;}
.form-control-sm{font-size:.85rem;padding:.25rem .5rem;}
.table-small td, .table-small th{padding:.3rem;font-size:.85rem;}
.autocomplete-suggestions{border:1px solid #ddd; max-height:150px; overflow-y:auto; position:absolute; background:#fff; z-index:1000;}
.autocomplete-suggestion{padding:5px; cursor:pointer;}
.autocomplete-suggestion:hover{background:#f0f0f0;}
.chart-small{height:200px; max-width:100%;}
</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-light bg-light">
<div class="container">
<a class="navbar-brand" href="#">Service Center</a>
<div class="ms-auto">
<span class="me-3">Hi, <?php echo htmlspecialchars($user['name']); ?></span>
<a href="logout.php" class="btn btn-outline-secondary btn-sm">Logout</a>
</div>
</div>
</nav>

<div class="container py-3">
<h4>Dashboard</h4>
<div class="row g-2 mb-3">
<div class="col-6 col-md-3"><button class="btn btn-primary w-100 togglePanel" data-target="#panelJobsheet">New Jobsheet</button></div>
<div class="col-6 col-md-3"><button class="btn btn-success w-100 togglePanel" data-target="#panelList">List Jobsheets</button></div>
<div class="col-6 col-md-3"><button class="btn btn-info w-100 togglePanel" data-target="#panelAnalytics">Analytics</button></div>
<?php if($user['role']=='admin'){ ?>
<div class="col-6 col-md-3"><button class="btn btn-warning w-100 togglePanel" data-target="#panelUsers">Manage Users</button></div>
<?php } ?>
</div>

<!-- Jobsheet Form Panel -->
<div class="collapse card card-body card-small" id="panelJobsheet">
<div id="formMessage"></div>
<form id="newJobsheetForm" autocomplete="off">
<div class="mb-2"><input type="text" name="customer_name" class="form-control form-control-sm text-uppercase" placeholder="Customer Name" required></div>
<div class="mb-2"><input type="text" name="customer_mobile" class="form-control form-control-sm" placeholder="Customer Mobile" required></div>
<div class="mb-2 row g-2">
<div class="col-6"><input type="text" name="brand" class="form-control form-control-sm text-uppercase" placeholder="Brand"></div>
<div class="col-6"><input type="text" name="model" class="form-control form-control-sm text-uppercase" placeholder="Model"></div>
</div>
<div class="mb-2"><input type="text" name="fault" class="form-control form-control-sm text-uppercase" placeholder="Fault"></div>
<div class="mb-2"><textarea name="description" class="form-control form-control-sm" placeholder="Description"></textarea></div>
<div class="mb-2 row g-2">
<div class="col-6"><input type="number" step="0.01" name="expected_price" class="form-control form-control-sm" placeholder="Expected Price"></div>
<div class="col-6">
<select name="technician_id" class="form-select form-select-sm">
<option value="">Assign Technician</option>
<?php foreach($technicians as $t) echo "<option value='{$t['id']}'>{$t['name']}</option>"; ?>
</select>
</div>
</div>
<button class="btn btn-primary btn-sm w-100">Create Jobsheet</button>
</form>
</div>

<!-- Jobsheet List Panel -->
<div class="collapse card card-body card-small" id="panelList">
<div class="row g-2 mb-2">
<div class="col-6 col-md-3"><input type="text" id="searchJob" class="form-control form-control-sm" placeholder="Search"></div>
<div class="col-6 col-md-3"><select id="filterTech" class="form-select form-select-sm"><option value="">All Technicians</option><?php foreach($technicians as $t) echo "<option value='{$t['id']}'>{$t['name']}</option>"; ?></select></div>
<div class="col-6 col-md-3"><select id="filterStatus" class="form-select form-select-sm"><option value="">All Status</option><option value="created">Created</option><option value="in_progress">In Progress</option><option value="delivered">Delivered</option><option value="return_no_repair">Return No Repair</option></select></div>
<div class="col-6 col-md-3"><button id="filterBtn" class="btn btn-success btn-sm w-100">Filter</button></div>
</div>
<div id="jobsheetTable"></div>
</div>

<!-- Analytics Panel -->
<div class="collapse card card-body card-small" id="panelAnalytics">
<div class="row">
<div class="col-md-6 mb-2"><canvas id="jobsStatusChart" class="chart-small"></canvas></div>
<div class="col-md-6 mb-2"><canvas id="jobsBrandChart" class="chart-small"></canvas></div>
<div class="col-md-6 mb-2"><canvas id="jobsModelChart" class="chart-small"></canvas></div>
<div class="col-md-6 mb-2"><canvas id="jobsFaultChart" class="chart-small"></canvas></div>
</div>
</div>

<!-- User Management Panel -->
<?php if($user['role']=='admin'){ ?>
<div class="collapse card card-body card-small" id="panelUsers">
<h5>Create User</h5>
<form id="newUserForm">
<input type="text" name="name" placeholder="Full Name" class="form-control form-control-sm mb-1" required>
<input type="text" name="mobile" placeholder="Mobile" class="form-control form-control-sm mb-1" required>
<input type="password" name="password" placeholder="Password" class="form-control form-control-sm mb-1" required>
<select name="role" class="form-select form-select-sm mb-1" required>
<option value="">Select Role</option>
<option value="frontdesk">Frontdesk</option>
<option value="technician">Technician</option>
<option value="admin">Admin</option>
</select>
<button class="btn btn-sm btn-primary w-100">Create User</button>
</form>
<div id="userFormMessage"></div>
</div>
<?php } ?>

</div>

<script>
$(document).ready(function(){

// Toggle panels
$(".togglePanel").click(function(){
    var target=$(this).data('target');
    $(".collapse").not(target).collapse('hide');
    $(target).collapse('toggle');
});

// Create Jobsheet
$("#newJobsheetForm").submit(function(e){
    e.preventDefault();
    $.post('jobsheet_new_ajax.php', $(this).serialize(), function(res){
        let data=JSON.parse(res);
        let msg = data.status=='success' ? '<div class="alert alert-success">'+data.message+'</div>' : '<div class="alert alert-danger">'+data.message+'</div>';
        $("#formMessage").html(msg);
        if(data.status=='success') $("#newJobsheetForm")[0].reset();
        loadJobsheets();
    });
});

// Load Jobsheets
function loadJobsheets(){
    let search=$("#searchJob").val();
    let tech=$("#filterTech").val();
    let status=$("#filterStatus").val();
    $.get('jobsheet_list_ajax.php',{search:search,technician:tech,status:status},function(res){
        $("#jobsheetTable").html(res);
        // Status change
        $(".statusSelect").each(function(){
            let select = $(this);
            if(select.val()=='delivered') select.prop('disabled', true);
        });
        $(".statusSelect").change(function(){
            let id=$(this).data("id");
            let val=$(this).val();
            $.post('jobsheet_update_status.php',{id:id,status:val},function(){ loadJobsheets(); });
        });
        // Delete
        $(".deleteBtn").click(function(){
            if(confirm('Delete jobsheet?')){
                let id=$(this).data("id");
                $.post('jobsheet_delete.php',{id:id},function(){ loadJobsheets(); });
            }
        });
    });
}
$("#filterBtn").click(loadJobsheets);
$("#searchJob").on('keyup',loadJobsheets);
loadJobsheets();

// Create User
$("#newUserForm").submit(function(e){
    e.preventDefault();
    $.post('user_create_ajax.php', $(this).serialize(), function(res){
        let data=JSON.parse(res);
        let msg = data.status=='success' ? '<div class="alert alert-success">User created</div>' : '<div class="alert alert-danger">'+data.message+'</div>';
        $("#userFormMessage").html(msg);
        $("#newUserForm")[0].reset();
    });
});

// Analytics
$.get('analytics_ajax.php', function(res){
    let data=JSON.parse(res);
    new Chart($("#jobsStatusChart"),{type:'pie',data:{labels:data.status.labels,datasets:[{data:data.status.counts,backgroundColor:['#36a2eb','#ff6384','#ffce56','#4bc0c0']}]},options:{responsive:true}});
    new Chart($("#jobsBrandChart"),{type:'bar',data:{labels:data.brand.labels,datasets:[{label:'Jobsheets',data:data.brand.counts,backgroundColor:'rgba(54,162,235,0.6)'}]},options:{responsive:true,scales:{y:{beginAtZero:true}}}});
    new Chart($("#jobsModelChart"),{type:'bar',data:{labels:data.model.labels,datasets:[{label:'Jobsheets',data:data.model.counts,backgroundColor:'rgba(255,99,132,0.6)'}]},options:{responsive:true,scales:{y:{beginAtZero:true}}}});
    new Chart($("#jobsFaultChart"),{type:'bar',data:{labels:data.fault.labels,datasets:[{label:'Jobsheets',data:data.fault.counts,backgroundColor:'rgba(75,192,192,0.6)'}]},options:{responsive:true,scales:{y:{beginAtZero:true}}}});
});

});
</script>
</body>
</html>
