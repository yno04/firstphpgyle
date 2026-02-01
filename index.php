<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="index.css">
  <title>Personal Information Card</title>
</head>
<body>

<?php
$name = "Frenzy Gyle Ochea";
$age = 20;
$address = "Lapu-Lapu City";
$course = "Information Technology";
$email = "Frenzygyle.gmail.com";
$image = "gylerks.jpg"; // Make sure this image exists in your folder
?>

<div class="card">
  <h3>Personal Information</h3>

  <div class="photo-box">
    <img src="<?= $image ?>" alt="Profile Image" />
  </div>

  <div class="info">
    <p><span class="label">Name:</span> <?= $name ?></p>
    <p><span class="label">Age:</span> <?= $age ?></p>
    <p><span class="label">Address:</span> <?= $address ?></p>
    <p><span class="label">Course:</span> <?= $course ?></p>
    <p><span class="label">Email:</span> <?= $email ?></p>
  </div>
</div>

</body>
</html>
