<?php

session_start();

include '../config/connection.php';

if(!isset($_SESSION['register'])){

    header("Location: register.php");

    exit;

}

$data = $_SESSION['register'];

$input_code = implode("",$_POST['code']);

if(time()-$data['created_at'] > 600){

    die("Verification expired.");

}

if($input_code != $data['code']){

    die("Wrong verification code.");

}

$stmt = mysqli_prepare(

$con,

"INSERT INTO users(username,email,password)

VALUES(?,?,?)"

);

mysqli_stmt_bind_param(

$stmt,

"sss",

$data['username'],

$data['email'],

$data['password']

);

mysqli_stmt_execute($stmt);

unset($_SESSION['register']);

header("Location: login.php?verified=1");

exit;