<?php

session_start();

if(
!isset($_SESSION['user_id'])
){
    header(
    "Location: login.php"
    );
    exit();
}

?>

<!DOCTYPE html>
<html>
<head>

<title>Dashboard</title>

<link rel="stylesheet"
href="assets/css/style.css">

</head>

<body>

<div class="container">

<h1>
Welcome,
<?php
echo $_SESSION['username'];
?>
</h1>

<p>
Your Nyagil Fire account is working successfully.
</p>

<a href="logout.php"
class="btn">

Logout

</a>

</div>

</body>
</html>