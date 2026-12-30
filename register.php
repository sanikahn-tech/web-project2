<!DOCTYPE html>
<html>
<head>
    <title>Registration Success</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = htmlspecialchars($_POST["name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $gender = htmlspecialchars($_POST["gender"]);
    $course = htmlspecialchars($_POST["course"]);
    $address = htmlspecialchars($_POST["address"]);

    echo "<h1>Registration Successful!</h1>";

    echo "<h3>Submitted Details</h3>";

    echo "<p><b>Name:</b> $name</p>";
    echo "<p><b>Email:</b> $email</p>";
    echo "<p><b>Phone:</b> $phone</p>";
    echo "<p><b>Gender:</b> $gender</p>";
    echo "<p><b>Course:</b> $course</p>";
    echo "<p><b>Address:</b> $address</p>";

} else {
    echo "Please submit the registration form.";
}
?>

</div>

</body>
</html>