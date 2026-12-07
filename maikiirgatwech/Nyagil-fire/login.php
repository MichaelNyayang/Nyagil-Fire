<?php

session_start();

include "includes/database.php";

if(isset($_POST['login'])){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $db->prepare(
        "SELECT * FROM users WHERE email=:email"
    );

    $stmt->bindValue(':email',$email);

    $result = $stmt->execute();

    $user = $result->fetchArray(SQLITE3_ASSOC);

    if(
        $user &&
        password_verify(
            $password,
            $user['password_hash']
        )
    ){

        $_SESSION['user_id'] =
        $user['id'];

        $_SESSION['username'] =
        $user['username'];

        header("Location: dashboard.php");
        exit();

    } else {

        echo "Invalid Email or Password";

    }
}
?>