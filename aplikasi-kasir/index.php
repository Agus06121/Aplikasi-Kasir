<?php
session_start();
require 'config/database.php';
if (!empty($_SESSION['user'])) { header('Location: dashboard.php'); exit; }
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $u=trim($_POST['username']??''); $p=$_POST['password']??'';
  $stmt=$conn->prepare('SELECT id,username,nama,password,role FROM users WHERE username=? LIMIT 1');
  $stmt->bind_param('s',$u); $stmt->execute(); $res=$stmt->get_result(); $user=$res->fetch_assoc();
  if($user && password_verify($p,$user['password'])){ unset($user['password']); $_SESSION['user']=$user; header('Location: dashboard.php'); exit; }
  $error='Username atau password salah.';
}
?>
<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login - Aplikasi Kasir</title><link rel="stylesheet" href="assets/style.css"></head>
<body class="login-page"><div class="login-box"><h1>▣ Aplikasi Kasir</h1><p>Login untuk melanjutkan</p><?php if($error):?><div class="error"><?=htmlspecialchars($error)?></div><?php endif;?><form method="post"><div class="form-group"><label>Username</label><input class="form-control" name="username" required autofocus></div><div class="form-group"><label>Password</label><input class="form-control" type="password" name="password" required></div><button class="btn btn-primary" type="submit">Login</button></form><p style="font-size:12px;margin-top:20px">Demo: admin / admin123</p></div></body></html>
