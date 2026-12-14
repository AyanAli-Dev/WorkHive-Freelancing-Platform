<?php
$freelancers = [
  ["name"=>"Semona K.", "skill"=>"Logo & Brand Designer", "rating"=>"5.0", "jobs"=>"45 Jobs Done", "price"=>1500, "emoji"=>"👩‍🎨"],
  ["name"=>"Ayan A.", "skill"=>"Website Developer", "rating"=>"4.9", "jobs"=>"32 Jobs Done", "price"=>10000, "emoji"=>"👨‍💻"],
  ["name"=>"Mahnoor S.", "skill"=>"Video Editor", "rating"=>"4.8", "jobs"=>"60 Jobs Done", "price"=>2000, "emoji"=>"🎬"],
  ["name"=>"Hira F.", "skill"=>"Content Writer", "rating"=>"4.9", "jobs"=>"28 Jobs Done", "price"=>1000, "emoji"=>"✍️"],
];
?>
<!DOCTYPE html>
<html>
<head>
<title>Find Freelancers - WorkHive</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.list{max-width:1000px; margin:30px auto; padding:0 20px}
.grid{display:flex; flex-wrap:wrap; gap:20px; justify-content:center}
.f-card{background:white; width:230px; padding:20px; border-radius:15px; text-align:center; box-shadow:0 0 10px #ddd}
.f-card .emoji{font-size:55px}
.f-card button{background:#00e676; border:none; padding:10px 18px; border-radius:10px; font-weight:bold; cursor:pointer; margin-top:10px}
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="list">
<h2>🌟 Top Freelancers</h2>
<p>Best rated freelancers - Direct hire karo</p>
<div class="grid">
<?php foreach($freelancers as $f){ ?>
<div class="f-card">
<div class="emoji"><?php echo $f['emoji']; ?></div>
<h3 style="margin:10px 0 5px"><?php echo $f['name']; ?></h3>
<p><?php echo $f['skill']; ?></p>
<p>⭐ <?php echo $f['rating']; ?> | <?php echo $f['jobs']; ?></p>
<p><b>Starting from Rs. <?php echo $f['price']; ?></b></p>
<button>View Profile</button>
</div>
<?php } ?>
</div>
</div>

</body>
</html>
