<?php
require_once dirname(__DIR__).'/includes/functions.php';
if(!empty($_SESSION['admin_id'])){header('Location: dashboard.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){verify_csrf();$q=db()->prepare('SELECT id,username,password_hash,role FROM admins WHERE username=? AND is_active=1');$q->execute([trim($_POST['username']??'')]);$a=$q->fetch();if($a&&password_verify($_POST['password']??'',$a['password_hash'])){session_regenerate_id(true);$_SESSION['admin_id']=$a['id'];$_SESSION['admin_username']=$a['username'];$_SESSION['admin_role']=$a['role'];admin_log('admin.login');header('Location: dashboard.php');exit;} $error='Incorrect username or password.';}
$pageTitle='Admin login';require dirname(__DIR__).'/includes/header.php';?>
<div class="section-head"><div><div class="eyebrow">ACN STORE CONTROL PANEL</div><h2>Admin login</h2></div></div><div class="panel" style="max-width:480px"><?php if($error):?><div class="notice error"><?=e($error)?></div><?php endif;?><form method="post"><?=csrf_field()?><div class="field"><label>Username</label><input name="username" required autocomplete="username"></div><div class="field"><label>Password</label><input type="password" name="password" required autocomplete="current-password"></div><button class="btn">Sign in</button></form><p class="muted small">Create the first administrator using the one-time installer instructions in docs/SETUP.md. Remove install.php after setup.</p></div>
<?php require dirname(__DIR__).'/includes/footer.php';?>
