<?php
$jobs = [
  ["title"=>"Logo Design Chahiye", "cat"=>"Design", "budget"=>2000, "by"=>"Ayesha", "time"=>"2 hours ago"],
  ["title"=>"Instagram Reels Edit Karwani Hain", "cat"=>"Video", "budget"=>3000, "by"=>"Bilal", "time"=>"5 hours ago"],
  ["title"=>"Website Banwani Hai - Shop Ke Liye", "cat"=>"Development", "budget"=>15000, "by"=>"Sara", "time"=>"1 day ago"],
  ["title"=>"Urdu Articles Likhwane Hain", "cat"=>"Writing", "budget"=>5000, "by"=>"Hassan", "time"=>"2 days ago"],
];
?>
<!DOCTYPE html>
<html>
<head>
<title>Find Jobs - WorkHive</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>.job-list{max-width:800px; margin:30px auto; padding:0 20px} .job-card{background:white; padding:20px; border-radius:15px; margin-bottom:15px; box-shadow:0 0 10px #ddd; display:flex; justify-content:space-between; align-items:center} .job-card button{background:#111; color:white; border:none; padding:10px 18px; border-radius:10px; cursor:pointer}</style>
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="job-list">
<h2>💼 Latest Jobs</h2>
<p>Freelancer ke liye nayi jobs - Apply karo</p>

<?php foreach($jobs as $j){ ?>
<div class="job-card">
<div>
<h3 style="margin:0"><?php echo $j['title']; ?></h3>
<p>📂 <?php echo $j['cat']; ?> | 👤 By <?php echo $j['by']; ?> | ⏰ <?php echo $j['time']; ?></p>
</div>
<div style="text-align:right">
<div style="font-weight:bold; color:#00b894; font-size:18px">Rs. <?php echo $j['budget']; ?></div>
<button>Apply Now</button>
</div>
</div>
<?php } ?>

</div>
</body>
</html>
