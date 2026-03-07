<!DOCTYPE html>
<html>
<head>
<title>Personal Profile Generator</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>

<link rel="stylesheet" href="style.css">

</head>

<body>

<div class="container d-flex justify-content-center align-items-center min-vh-100">

<div class="profile-card">

<h2 class="text-center mb-4">✨ Personal Profile Generator</h2>

<form action="profile.php" method="POST" enctype="multipart/form-data">

<div class="input-group">
<span class="input-group-addon">Enter Name</span>
<input type="text" name="fullname" class="form-control" required>
</div>
<br>

<div class="input-group">
<span class="input-group-addon">Enter Age</span>
<input type="number" name="age" class="form-control" required>
</div>
<br>
<div class="input-group">
<span class="input-group-addon">Course/Program</span>
<input type="text" name="course" class="form-control" required>
</div>

<div class="input-group">
<span class="input-group-addon"><i class="glyphicon glyphicon-user"></i></span>
<input type="email" name="email" class="form-control" required  placeholder="Email">
</div>

<div class="mb-3">
<label>Gender</label><br>

<input type="radio" name="gender" value="Male" required> Male
<input type="radio" name="gender" value="Female"> Female
<input type="radio" name="gender" value="Other"> Other

</div>

<div class="mb-3">
<label>Hobbies</label><br>

<input type="checkbox" name="hobbies[]" value="Reading"> Reading
<input type="checkbox" name="hobbies[]" value="Gaming"> Gaming
<input type="checkbox" name="hobbies[]" value="Sports"> Sports
<input type="checkbox" name="hobbies[]" value="Music"> Music
<input type="checkbox" name="hobbies[]" value="Traveling"> Traveling
<input type="checkbox" name="hobbies[]" value="Cooking"> Cooking
<input type="checkbox" name="hobbies[]" value="Drawing">Drawing
<input type="checkbox" name="hobbies[]" value="Painting">Painting

</div>
 <div class="input-group">
      
<div class="input-group">
	<span class="input-group-addon">Text</span>
      <input id="msg" type="text" class="form-control" name="msg" placeholder="Additional Info">
    </div>


<div class="mb-3">
<label>Upload Profile Image</label>
<input type="file" name="profileImage" class="form-control" required>
</div>

<button class="btn btn-custom w-100">Generate Profile 🚀</button>

</form>

</div>
</div>

</body>
</html>