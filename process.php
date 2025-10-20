<?php

session_start();
require_once 'connection.php';

// Retrieve form data
$name =  trim($_POST['name'] ?? '');
$password = trim($_POST['password'] ?? '');
$email = trim($_POST['email'] ?? '');

$confirm_password = trim($_POST['confirm_password']);

$errors = [];

// Validate form data

if($name === ''){
    $errors[] = "Name is required!";
}

if($email === ''){
    $errors[] = "Email is required!";
}elseif(!filter_var($email, FILTER_VALIDATE_EMAIL)){
    $errors[] = "Invalid email format!";
}

if($password === ''){
    $errors[] = "Password is rquired!";
}elseif (strlen($password) <6) {
    $errors[] = "Password must be at least 6 characters long";
}

if($password !== $confirm_password){
    $errors[] = "Passwords do not match!";
}

if(!empty($errors)){
    foreach($errors as $error){
        echo "<p>$error</p>";
    }
    exit;
}


// check if email already exists

$check_email = $mysqli->prepare("SELECT id FROM users WHERE email  =? ");
if(!$check_email){
 exit("Prepare failed: ". $mysqli->$error);
}


$check_email->bind_param('s', $email);
$check_email->execute();
$check_email->store_result();

if($check_email->num_rows>0){
    echo "<p>Email already registered</p>";
    $check_email->close();
    exit();
}

// hash password

$hash_password = password_hash($password, PASSWORD_DEFAULT);

// INSERT INTO DB PREPARED STATEMENT

$inside = $mysqli->prepare("INSERT INTO users(username, email, password) VALUE (?,?,?)");

if(!$inside){
    exit("Prepare Failed: " .$mysqli->$error);
}

$inside->bind_param('sss', $name, $email, $hash_password);

$ok = $inside->execute();

if($ok){
    echo "<p>Registration Successful </p>";
}else{
    echo "<p>Registration failed!</p>";
}
$inside->close();
$mysqli->close();