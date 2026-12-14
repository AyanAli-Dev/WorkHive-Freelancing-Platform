<?php
$message = "";
if(isset($_POST['login'])){
  $email = $_POST['email'];
  $message = "Welcome back! 👋 $email se login ho gaya hai.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login - WorkHive</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>.form-box{max-width:450px; margin:40px auto; background:white; padding:30px; border-radius:15px; box-shadow:0 0 15px #ddd; text-align:center} input{width:90%; padding:12px; margin:10px; border-radius:10px; border:1px solid #ddd} button{background:#111; color:white; border:none; padding:12px 25px; border-radius:10px; font-weight:bold; cursor:pointer}</style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="form-box">
<h2>Welcome Back! 👋</h2>
<form method="POST">
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<button type="submit" name="login">Login</button>
</form>
<?php if($message!=""){ echo "<p><b>$message</b></p>"; } ?>
<p>Account nahi hai? <a href="signup.php">Signup karo</a></p>
</div>
</body>
</html>
