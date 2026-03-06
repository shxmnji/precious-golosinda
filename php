<!DOCTYPE html>
<html>
<head>
    <title>Your Profile</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="profile-card">

<?php
session_start();

if (isset($_POST["login"])) {
    if(!empty($_POST["username"] && $_POST["name"] && $_POST["Age"])){
        $_SESSION['name'] = $_POST["name"];
        $_SESSION['username'] = $_POST["username"];
        $_SESSION['Age'] = $_POST["Age"];
    
        header("Location: home.php");
    }  else{
        echo "Missing name/username/password <br>";
    }  
}

$name = $_POST['name'];
$age = $_POST['age'];
$course = $_POST['course'];
$email = $_POST['email'];
$hobbies = $_POST['hobbies'];
$gender = $_POST['Gender'];


$bio = $_POST['bio'];

echo "<h2>$name</h2>";
echo "<p><strong>Age:</strong> $age</p>";
echo "<p><strong>City:</strong> $city</p>";
echo "<p><strong>Hobby:</strong> $hobby</p>";
echo "<p><strong>Bio:</strong> $bio</p>";
?>

<br>
<a href="index.php">Create Another Profile</a>

</div>

</body>
</html>