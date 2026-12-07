<?php

include "includes/database.php";

if(isset($_POST['register'])){

    $username = $_POST['username'];
    $email = $_POST['email'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $stmt = $db->prepare(
        "INSERT INTO users
        (username,email,password_hash)
        VALUES (:username,:email,:password)"
    );

    $stmt->bindValue(':username',$username);
    $stmt->bindValue(':email',$email);
    $stmt->bindValue(':password',$password);

    $stmt->execute();

    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Register | Nyagil Fire</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="container">

<h1>Create Account</h1>

<form method="POST">

<input
type="text"
name="username"
placeholder="Username"
required>

<input
type="email"
name="email"
placeholder="Email Address"
required>

<input
type="password"
name="password"
placeholder="Password"
required>

<button
type="submit"
name="register">

Register

</button>

</form>

<br>

<a href="login.php">
Already have an account? Login
</a>

</div>

</body>
</html>