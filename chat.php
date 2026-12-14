<?php
// Dummy Chat - Baad me ye Database se aayega
$messages = [
  ["from"=>"Client Ayesha", "msg"=>"Assalam-o-Alaikum! Mujhe logo banwana hai.", "time"=>"10:02 AM", "me"=>false],
  ["from"=>"Me", "msg"=>"Walaikum Salam! Zaroor, kaisa logo chahiye?", "time"=>"10:05 AM", "me"=>true],
  ["from"=>"Client Ayesha", "msg"=>"Meri shop ke liye, pink color me, stylish sa.", "time"=>"10:06 AM", "me"=>false],
  ["from"=>"Me", "msg"=>"Ho jayega! 2 din me bana dungi, Rs. 2000 me.", "time"=>"10:07 AM", "me"=>true],
  ["from"=>"Client Ayesha", "msg"=>"Done! Kaam shuru karo ✅", "time"=>"10:08 AM", "me"=>false],
];

$new_msg = "";
if(isset($_POST['send'])){
  $new_msg = $_POST['message'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Chat - WorkHive</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.chat-box{max-width:650px; margin:30px auto; background:white; border-radius:20px; box-shadow:0 0 15px #ddd; overflow:hidden}
.chat-header{background:#111; color:white; padding:15px 20px; display:flex; justify-content:space-between; align-items:center}
.chat-body{padding:20px; height:350px; overflow-y:auto; background:#f9f9f9}
.msg{max-width:75%; padding:12px 15px; border-radius:15px; margin-bottom:12px}
.msg-other{background:white; box-shadow:0 0 5px #ddd}
.msg-me{background:#00e676; margin-left:auto; text-align:right}
.msg small{color:#666; font-size:11px}
.chat-input{display:flex; padding:15px; background:white; border-top:1px solid #eee}
.chat-input input{flex:1; padding:12px; border-radius:10px; border:1px solid #ddd}
.chat-input button{background:#111; color:white; border:none; padding:12px 20px; border-radius:10px; margin-left:10px; cursor:pointer; font-weight:bold}
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="chat-box">
<div class="chat-header">
<div><b>👩‍🎨 Client Ayesha</b><br><small style="color:#00e676">● Online Now</small></div>
<div>💼 Logo Design - Rs. 2000</div>
</div>

<div class="chat-body">
<?php foreach($messages as $m){ ?>
<div class="msg <?php echo $m['me'] ? 'msg-me' : 'msg-other'; ?>">
<b><?php echo $m['from']; ?></b><br>
<?php echo $m['msg']; ?><br>
<small><?php echo $m['time']; ?></small>
</div>
<?php } ?>

<?php if($new_msg!=""){ ?>
<div class="msg msg-me"><b>Me</b><br><?php echo $new_msg; ?><br><small>Just now</small></div>
<?php } ?>
</div>

<form method="POST" class="chat-input">
<input type="text" name="message" placeholder="Message likho..." required>
<button type="submit" name="send">Send ➤</button>
</form>
</div>

</body>
</html>
