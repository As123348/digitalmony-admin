<?php require 'config.php';
if(!empty($_SESSION['u'])){ header('Location: dashboard.php'); exit; }
$err='';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $u=trim($_POST['username']??''); $p=$_POST['password']??'';
  // ek hi form: role username/password se apne aap detect hota hai (admin ya retailer)
  if(isset($USERS[$u]) && hash_equals($USERS[$u]['pass'],$p)){
    session_regenerate_id(true);
    $_SESSION['u']=$USERS[$u];
    header('Location: dashboard.php'); exit;
  }
 $err='Invalid username or password. Please check your credentials and try again.';
}
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>Login | Digital Mony Global</title>
<link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
<link href="assets/css/style.css" rel="stylesheet"></head>
<body class="login-body">
<div class="login-wrap">
  <div class="login-art"><div class="streaks"><i></i><i></i><i></i><i></i><i></i></div>
    <h1>Simplify Every<br>Digital Payment.</h1>
    <p>AePS, Money Transfer, BBPS, Recharge aur PAN — retailers aur admin ke liye ek fast panel.</p></div>
  <form class="login-card" method="post" autocomplete="off">
    <img src="assets/img/logo.png" alt="Digital Mony Global" class="login-logo">
    <h2>Sign in</h2>
    <!-- <p class="text-muted small mb-3">Welcome back! Sign in to access your Digital Mony Global dashboard</p> -->
    <?php if($err): ?><div class="alert alert-danger py-2"><?= htmlspecialchars($err) ?></div><?php endif; ?>
    <label class="lbl" for="username">Username</label>
    <div class="inp"><i class="bi bi-person"></i><input name="username" id="username" required autofocus placeholder="Enter username" value="<?= htmlspecialchars($_POST['username']??'') ?>"></div>
    <label class="lbl" for="pw">Password</label>
    <div class="inp"><i class="bi bi-key"></i><input type="password" name="password" id="pw" required placeholder="Enter password"><button type="button" id="eye" aria-label="Show password"><i class="bi bi-eye"></i></button></div>
    <button class="btn-brand w-100 mt-3" type="submit">Sign in</button>
    <small class="demo-hint">Demo: admin / admin123 &nbsp;•&nbsp; retailer / retailer123</small>
  </form>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$('#eye').on('click',function(){var p=$('#pw');var s=p.attr('type')==='password';p.attr('type',s?'text':'password');$(this).find('i').toggleClass('bi-eye bi-eye-slash');});
</script></body></html>