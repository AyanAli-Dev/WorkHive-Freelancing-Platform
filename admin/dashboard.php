<?php
// Dummy Data - Baad me ye Database se aayega
$total_users = 128;
$total_jobs = 45;
$total_orders = 32;
$total_earning = 185000;
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Dashboard - WorkHive</title>
<link rel="stylesheet" href="../assets/css/style.css">
<style>
.dashboard{max-width:1000px; margin:30px auto; padding:0 20px}
.stats{display:flex; flex-wrap:wrap; gap:20px; justify-content:center}
.stat{background:white; width:210px; padding:20px; border-radius:15px; text-align:center; box-shadow:0 0 10px #ddd}
.stat h2{font-size:32px; margin:5px 0; color:#00b894}
.table-box{background:white; padding:20px; border-radius:15px; margin-top:20px; box-shadow:0 0 10px #ddd}
table{width:100%; border-collapse:collapse}
th,td{padding:12px; text-align:left; border-bottom:1px solid #eee}
.approve{background:#00e676; border:none; padding:6px 12px; border-radius:8px; cursor:pointer; font-weight:bold}
.reject{background:#ff6b6b; color:white; border:none; padding:6px 12px; border-radius:8px; cursor:pointer}
</style>
</head>
<body>

<div style="background:#111; color:white; padding:15px 30px; display:flex; justify-content:space-between">
<div style="font-size:22px; font-weight:bold">💼 WorkHive <span style="color:#00e676">Admin</span></div>
<div><a href="../index.php" style="color:white; text-decoration:none">View Website →</a></div>
</div>

<div class="dashboard">
<h2>👋 Welcome Back, Admin Semona!</h2>
<p>Aaj ka overview dekho</p>

<div class="stats">
<div class="stat"><div>👥</div><h2><?php echo $total_users; ?></h2><p>Total Users</p></div>
<div class="stat"><div>💼</div><h2><?php echo $total_jobs; ?></h2><p>Total Jobs</p></div>
<div class="stat"><div>📦</div><h2><?php echo $total_orders; ?></h2><p>Completed Orders</p></div>
<div class="stat"><div>💰</div><h2>Rs. <?php echo $total_earning; ?></h2><p>Total Earning</p></div>
</div>

<div class="table-box">
<h3>🆕 New Jobs - Approve Karo</h3>
<table>
<tr><th>Job</th><th>Client</th><th>Budget</th><th>Action</th></tr>
<tr><td>Logo Design Chahiye</td><td>Ayesha</td><td>Rs. 2000</td><td><button class="approve">Approve ✅</button> <button class="reject">Reject ❌</button></td></tr>
<tr><td>Website Banwani Hai</td><td>Sara</td><td>Rs. 15000</td><td><button class="approve">Approve ✅</button> <button class="reject">Reject ❌</button></td></tr>
<tr><td>Reels Edit Karwani Hain</td><td>Bilal</td><td>Rs. 3000</td><td><button class="approve">Approve ✅</button> <button class="reject">Reject ❌</button></td></tr>
</table>
</div>

<div class="table-box">
<h3>👥 Latest Users</h3>
<table>
<tr><th>Name</th><th>Type</th><th>Joined</th></tr>
<tr><td>Mahnoor S.</td><td>Freelancer</td><td>Today</td></tr>
<tr><td>Hassan K.</td><td>Client</td><td>Yesterday</td></tr>
<tr><td>Hira F.</td><td>Freelancer</td><td>2 days ago</td></tr>
</table>
</div>

</div>

</body>
</html>
