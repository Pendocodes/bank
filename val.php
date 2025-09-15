<?php
session_start();
include 'dbh.php';

$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$username = $_POST['username'];
$email = $_POST['email'];
$password = $_POST['password'];
$phone = $_POST['phone'];
$confirm_password = $_POST['confirm'];

if (empty($firstname) || empty($lastname) || empty($username) || empty($email) || empty($password) || empty($phone) || empty($confirm_password)){
    $_SESSION['error'] = "All fields must be filled";
    header("Location: login.php");
    die();
}

if (strlen($password) < 8) {
    $_SESSION['error'] = "Password must have at least 8 characters";
    header("Location: login.php");
    die();
}

if ($password !== $confirm_password){
    $_SESSION['error'] = "Password do not match";
    header("Location: login.php");
    die();
}

$password_hash = password_hash($password, PASSWORD_DEFAULT);

$acct = "223" . rand(0000000, 9999999);

$sql = mysqli_query($conn, "INSERT INTO bankregistration (firstname, lastname, username, email, password, phonenumber, account_number) VALUES('$firstname', '$lastname', '$username', '$email', '$password_hash', '$phone', '$acct');");
$_SESSION['acct'] = $acct;
if($sql){
    $_SESSION['success'] = "Registration successful";
    header("Location: home.php");
}