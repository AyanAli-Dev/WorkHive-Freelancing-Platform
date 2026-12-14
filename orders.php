<?php
$orders = [
  ["id"=>"#WH-2026-128", "title"=>"Logo Design", "freelancer"=>"Semona K.", "price"=>2200, "status"=>"In Progress 🟡"],
  ["id"=>"#WH-2026-115", "title"=>"Website Banwani Thi", "freelancer"=>"Ayan A.", "price"=>15000, "status"=>"Completed ✅"],
  ["id"=>"#WH-2026-098", "title"=>"Reels Edit", "freelancer"=>"Mahnoor S.", "price"=>3000, "status"=>"Completed ✅"],
];
?>
<!DOCTYPE html>
<html>
<head>
<title>My Orders - WorkHive</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>.list{max-width:800px; margin:30px auto; padding:0 20px} .o-card{background:white; padding:20px; border-radius:15px; margin-bottom:15px; box-shadow:0 0 10px #ddd; display:flex; justify-content:space-between; align-items:center}</style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="list">
<h2>📦 My Orders</h2>
<?php foreach($orders as $o){ ?>
<div class="o-card">
<div><h3 style="margin:0"><?php echo $o['title']; ?></h3><p><?php echo $o['id']; ?> | Freelancer: <?php echo $o['freelancer']; ?></p><p><?php echo $o['status']; ?></p></div>
<div style="text-align:right"><b>Rs. <?php echo $o['price']; ?></b><br><button style="background:#111; color:white; border:none; padding:8px 15px; border-radius:8px; margin-top:5px; cursor:pointer">View Details</button></div>
</div>
<?php } ?>
</div>
</body>
</html>
