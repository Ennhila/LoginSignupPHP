<?php

session_start();
require_once 'php/config.php';

if(isset($_POST['signup'])){
    var_dump($_POST);
    $firstname = $_POST['firstName'] ?? '';
    $lastname = $_POST['lastName'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $role = $_POST['role'];

    $errors = [];

    if(empty($firstname) || strlen($firstname) < 3){
        $errors['firstName'] = "First name is required and must have at least 3 characters.";
    }
    if(empty($lastname) || strlen($lastname) < 3){
        $errors['lastName'] = "Last name is required and must have at least 3 characters.";
    }

    if(empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)){
        $errors['email'] = "The email address is not valid.";
    }

    if(empty($password)){
        $errors['password'] = "Password is required.";
    }elseif (strlen($password) < 6){
        $errors['password'] = "The password must be at least 6 characters.";
    }elseif(!preg_match('/[A-Z]/', $password) || !preg_match('/[0-9]/', $password) || !preg_match('/[\W_]/', $password)){
        $errors['password'] = "The password must contain at least 1 capital letter, 1 number, and 1 symbol.";
    }

    //if theres errors
    if(!empty($errors)){
        $_SESSION['register_errors'] = $errors;
        $_SESSION['register_old'] = ['firstName'=>$firstname, 'lastName'=>$lastname,'email'=>$email,'role'=>$role];
        header('Location: register.php');
        exit();
    }

    //if there's no errors
    $password = password_hash($password, PASSWORD_DEFAULT);
    $checkEmail = $conn->query("SELECT email FROM users WHERE email = '$email'");
    if($checkEmail->num_rows > 0){
        $_SESSION['register_errors'] = ['email'=>'Email is already registered!'];
        $_SESSION['register_old'] = ['firstName'=>$firstname, 'lastName'=>$lastname,'email'=>$email,'role'=>$role];
        header('Location: register.php');
        exit();
    }
    $conn->query("INSERT INTO users (firstName,lastName,email,password_hash,role) VALUES ('$firstname','$lastname','$email','$password','$role')");
    
    header('Location: login.php');
    exit();
}

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $result = $conn->query("SELECT * FROM users WHERE email = '$email'");

    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        if(password_verify($password, $user['password_hash'])){
            $_SESSION['firstname'] = $user['firstName'];
            $_SESSION['lastname'] = $user['lastName'];
            $_SESSION['email'] = $user['email'];

            if($user['role'] == 'admin'){
                header('Location: php/admin.php');
            }else{
                header('Location: php/user.php');
            }
            exit();
        }
    }
    $_SESSION['login_errors'] = 'Incorrect email or password';
    header('Location: login.php');
    exit();
}


?>