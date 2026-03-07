<?php

if($_SERVER["REQUEST_METHOD"] == "POST"){

$fullname = $_POST['fullname'];
$age = $_POST['age'];
$course = $_POST['course'];
$email = $_POST['email'];
$gender = $_POST['gender'];
$bio = $_POST['bio'];

$hobbies = $_POST['hobbies'];
$hobbyList = implode(", ", $hobbies);

$imageName = $_FILES['profileImage']['name'];
$tempName = $_FILES['profileImage']['tmp_name'];

$folder = "uploads/".$imageName;

move_uploaded_file($tempName, $folder);

}

?>

<!DOCTYPE html>
<html>
<head>

<title>User Profile</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container mt-5">

<div class="card shadow p-4 text-center">

<h2 class="mb-3">Generated Profile</h2>

<img src="<?php echo $folder ?>" class="profile-img mb-3">

<h3><?php echo $fullname ?></h3>

<p><strong>Age:</strong> <?php echo $age ?></p>
<p><strong>Course:</strong> <?php echo $course ?></p>
<p><strong>Email:</strong> <?php echo $email ?></p>
<p><strong>Gender:</strong> <?php echo $gender ?></p>

<p><strong>Hobbies:</strong> <?php echo $hobbyList ?></p>

<p><strong>Biography:</strong></p>

<p><?php echo $bio ?></p>

<a href="index.php" class="btn btn-secondary mt-3">Create Another Profile</a>

</div>

</div>

</body>
</html>