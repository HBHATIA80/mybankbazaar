<?php
require 'db.php';
if(session_status()===PHP_SESSION_NONE) session_start();

$error = '';
$success = '';

if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['action'])){
    $action = $_POST['action'];

    if($action==='signup'){
        $name = trim($_POST['name']);
        $mobile = trim($_POST['mobile']);
        $password = $_POST['password'];
        $role = $_POST['role'];

        if(empty($name) || empty($mobile) || empty($password) || empty($role)){
            $error="All fields are required!";
        } else {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE mobile=?");
            $stmt->execute([$mobile]);
            if($stmt->rowCount()>0){
                $error="Mobile number already registered!";
            } else {
                $hash = password_hash($password,PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (name,mobile,password,role) VALUES (?,?,?,?)");
                if($stmt->execute([$name,$mobile,$hash,$role])){
                    $success="User registered successfully!";
                } else {
                    $error="Registration failed!";
                }
            }
        }
    } elseif($action==='login'){
        $mobile = trim($_POST['mobile']);
        $password = $_POST['password'];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE mobile=?");
        $stmt->execute([$mobile]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if($user && password_verify($password,$user['password'])){
            $_SESSION['user']=$user;
            header('Location: dashboard.php');
            exit;
        } else {
            $error="Invalid mobile or password!";
        }
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Signup / Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-5">

<div class="card shadow-sm p-4 mb-3">
<h4 class="mb-3 text-center">Signup</h4>
<?php if($error && $_POST['action']=='signup') echo "<div class='alert alert-danger'>$error</div>";?>
<?php if($success && $_POST['action']=='signup') echo "<div class='alert alert-success'>$success</div>";?>
<form method="post">
<input type="hidden" name="action" value="signup">
<div class="mb-2"><input type="text" name="name" class="form-control" placeholder="Full Name" required></div>
<div class="mb-2"><input type="text" name="mobile" class="form-control" placeholder="Mobile Number" required></div>
<div class="mb-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
<div class="mb-3">
<select name="role" class="form-select" required>
<option value="">Select Role</option>
<option value="admin">Admin</option>
<option value="frontdesk">Frontdesk</option>
<option value="technician">Technician</option>
</select>
</div>
<button class="btn btn-primary w-100">Signup</button>
</form>
<div class="mt-2 text-center"><small>Already have an account? Login below.</small></div>
</div>

<div class="card shadow-sm p-4">
<h4 class="mb-3 text-center">Login</h4>
<?php if($error && $_POST['action']=='login') echo "<div class='alert alert-danger'>$error</div>";?>
<
