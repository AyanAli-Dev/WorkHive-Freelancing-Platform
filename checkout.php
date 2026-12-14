<?php
$order_done = false;
if(isset($_POST['pay'])){
  $order_done = true;
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Checkout - WorkHive</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.checkout{max-width:650px; margin:30px auto; background:white; padding:30px; border-radius:20px; box-shadow:0 0 15px #ddd}
.order-box{background:#f9f9f9; padding:20px; border-radius:15px; display:flex; justify-content:space-between; align-items:center}
input,select{width:95%; padding:12px; margin:10px 0; border-radius:10px; border:1px solid #ddd}
.pay-btn{background:#00e676; border:none; padding:15px; border-radius:10px; font-weight:bold; font-size:16px; cursor:pointer; width:100%}
.success{background:#e8ffe8; padding:20px; border-radius:15px; text-align:center}
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="checkout">
<?php if(!$order_done){ ?>
<h2>💳 Checkout - Order Confirm Karo</h2>

<div class="order-box">
<div>
<h3 style="margin:0">🎨 Logo Design</h3>
<p>Freelancer: Semona K. ⭐ 5.0<br>Delivery: 2 Days Me</p>
</div>
<div style="text-align:right">
<p>Service: Rs. 2000<br>WorkHive Fee: Rs. 200<br><b style="font-size:20px; color:#00b894">Total: Rs. 2200</b></p>
</div>
</div>

<h3>Payment Method</h3>
<form method="POST">
<select name="method">
<option value="【entity-JazzCash¦canonical_name=JazzCash】">【entity-JazzCash¦canonical_name=JazzCash】</option>
<option value="【entity-Easypaisa¦canonical_name=Easypaisa】">【entity-Easypaisa¦canonical_name=Easypaisa】</option>
<option value="Bank Transfer">Bank Transfer</option>
<option value="Debit Card">Debit / Credit Card</option>
</select>

<input type="text" name="number" placeholder="【entity-JazzCash¦canonical_name=JazzCash】 / 【entity-Easypaisa¦canonical_name=Easypaisa】 Number - 03XX-XXXXXXX" required>
<input type="text" name="name" placeholder="Account Holder Ka Naam" required>

<label><input type="checkbox" required style="width:auto"> I agree to WorkHive Terms & Conditions</label>

<button type="submit" name="pay" class="pay-btn">Rs. 2200 Pay Karo - Order Confirm ✅</button>
</form>

<p style="text-align:center; color:#888; font-size:13px">🔒 Payment 100% Secure Hai - Paisa Freelancer ko kaam complete hone ke baad milega</p>

<?php } else { ?>

<div class="success">
<h1>🎉 Order Confirm Ho Gaya!</h1>
<h3>Order ID: #WH-2026-128</h3>
<p><b>Logo Design</b> ka order Semona K. ko mil gaya hai.</p>
<p>Freelancer 2 din me kaam de degi.<br>Tum <a href="chat.php">Chat</a> me usse baat kar sakte ho.</p>
<p>Payment: Rs. 2200 - Paid ✅</p>
<button onclick="window.location.href='index.php'" style="background:#111; color:white; border:none; padding:12px 25px; border-radius:10px; cursor:pointer">Home Par Wapis Jao</button>
</div>

<?php } ?>
</div>

</body>
</html>
