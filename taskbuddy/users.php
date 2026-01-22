<?php
$conn = mysqli_connect("localhost", "root", "", "taskbuddy");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

$msg = "";

if (isset($_POST["register"])) {
    $email = $_POST["email"];
    $password = $_POST["password"];

    // Hash password (important)
    $hash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO user (email, password) VALUES ('$email', '$hash')";

    if (mysqli_query($conn, $sql)) {
        $msg = "User registered successfully!";
    } else {
        $msg = "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
</head>
<body>

<h2>Register</h2>

<form method="POST">
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button name="register">Register</button>
</form>

<p><?= $msg ?></p>

</body>
</html>
