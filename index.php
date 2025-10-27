<?php
require 'db.php';
if(session_status()==PHP_SESSION_NONE) session_start();
$error='';

if($_SERVER['REQUEST_METHOD']=='POST'){
    $mobile = trim($_POST['mobile']);
    $password = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE mobile=?");
    $stmt->execute([$mobile]);
    $user = $stmt->fetch();

    if($user && password_verify($password,$user['password'])){
        $_SESSION['user']=$user;
        header("Location: dashboard.php");
        exit;
    } else {
        $error="Invalid mobile or password.";
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<title>Login</title>
</head>
<body class="bg-light">
<div class="container py-5">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card p-4 shadow-sm">
<h4 class="text-center mb-3">Login</h4>
<?php if($error) echo "<div class='alert alert-danger'>$error</div>"; ?>
<form method="post">
<input type="text" name="mobile" placeholder="Mobile" class="form-control mb-2" required>
<input type="password" name="password" placeholder="Password" class="form-control mb-3" required>
<button class="btn btn-primary w-100">Login</button>
</form>
</div>
</div>
</div>
</div>
</body>
</html>
