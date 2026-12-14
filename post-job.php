<?php
$message = "";
$job_title = "";
if(isset($_POST['post_job'])){
  $job_title = $_POST['title'];
  $category = $_POST['category'];
  $budget = $_POST['budget'];
  $desc = $_POST['description'];
  $message = "🎉 Mubarak ho! Tumhari job '$job_title' post ho gayi hai. Ab freelancers tumhe proposal bhejenge.";
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Post a Job - WorkHive</title>
<link rel="stylesheet" href="assets/css/style.css">
<style>
.form-box{max-width:550px; margin:40px auto; background:white; padding:30px; border-radius:15px; box-shadow:0 0 15px #ddd}
input,select,textarea{width:95%; padding:12px; margin:10px 0; border-radius:10px; border:1px solid #ddd}
button{background:#00e676; border:none; padding:12px 25px; border-radius:10px; font-weight:bold; cursor:pointer; width:100%}
.success{background:#e8ffe8; padding:15px; border-radius:10px; margin-top:15px; text-align:center}
</style>
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="form-box">
<h2>📝 Post a New Job</h2>
<p>Apna kaam likho, freelancer khud tumhe dhoond lega</p>

<form method="POST">
<input type="text" name="title" placeholder="Job Title - jaise Logo Design Chahiye" required>

<select name="category">
<option value="Design">🎨 Design</option>
<option value="Development">💻 Website Development</option>
<option value="Video">🎬 Video Editing</option>
<option value="Writing">✍️ Content Writing</option>
<option value="Marketing">📢 Marketing</option>
</select>

<input type="number" name="budget" placeholder="Budget - Rs. me, jaise 2000" required>

<textarea name="description" rows="4" placeholder="Kaam ki poori detail likho... kya chahiye, kab tak chahiye?" required></textarea>

<button type="submit" name="post_job">Post Job 🚀</button>
</form>

<?php if($message!=""){ echo "<div class='success'><b>$message</b></div>"; } ?>

<p style="text-align:center; margin-top:15px"><a href="jobs.php">Sab Jobs Dekho →</a></p>
</div>

</body>
</html>
