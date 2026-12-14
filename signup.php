<?php
$message = "";
if(isset($_POST['signup'])){
  $name = $_POST['name'];
  $email = $_POST['email'];
  $type = $_POST['type'];
  $message = "Welcome $name! 🎉 Tumhara $type account ban gaya hai. Ab tum WorkHive use kar sakti ho.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Join - WorkHive</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>.form-box{max-width:450px; margin:40px auto; background:white; padding:30px; border-radius:15px; box-shadow:0 0 15px #ddd; text-align:center} input,select{width:90%; padding:12px; margin:10px; border-radius:10px; border:1px solid #ddd} button{background:#00e676; border:none; padding:12px 25px; border-radius:10px; font-weight:bold; cursor:pointer}</style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="form-box">
<h2>Join WorkHive 💼</h2>
<p>Free me account banao</p>
<form method="POST">
<input type="text" name="name" placeholder="Poora Naam" required>
<input type="email" name="email" placeholder="Email" required>
<input type="password" name="password" placeholder="Password" required>
<select name="type">
<option value="Freelancer">Main Freelancer hun - Kaam karna hai</option>
<option value="Client">Main Client hun - Kaam dena hai</option>
</select>
<button type="submit" name="signup">Create Account ✨</button>
</form>
<?php if($message!=""){ echo "<p><b>$message</b></p>"; } ?>
<p>Already account hai? <a href="login.php">Login karo</a></p>
</div>
</body>
</html>
