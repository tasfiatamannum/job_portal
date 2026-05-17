<?php

session_start();

include("../../config/database.php");

if($_POST['action'] == "register"){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $password = password_hash(
        $_POST['password'],
        PASSWORD_DEFAULT
    );

    $role = "employer";

    $stmt = $conn->prepare(
        "INSERT INTO users(name,email,password_hash,phone,role)
         VALUES(?,?,?,?,?)"
    );

    $stmt->bind_param(
        "sssss",
        $name,
        $email,
        $password,
        $phone,
        $role
    );

    $stmt->execute();

    header("Location: ../views/login/login.php");
}

if($_POST['action'] == "login"){

    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare(
        "SELECT * FROM users WHERE email=?"
    );

    $stmt->bind_param("s", $email);

    $stmt->execute();

    $result = $stmt->get_result();

    if($result->num_rows > 0){

        $user = $result->fetch_assoc();

        if(password_verify(
            $password,
            $user['password_hash']
        )){

            $_SESSION['user_id'] = $user['id'];

            $_SESSION['role'] = $user['role'];

            header(
                "Location: ../views/employer/dashboard.php"
            );

        }else{
            echo "Wrong Password";
        }

    }else{
        echo "User Not Found";
    }
}

?>