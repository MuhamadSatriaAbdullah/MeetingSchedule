<?php

session_start();

require '../vendor/autoload.php';
require '../config/connection.php';
require '../config/google-config.php';
require 'validation.php';

if (!isset($_GET['code'])) {
    die("No authorization code received.");
}

$token = $client->fetchAccessTokenWithAuthCode($_GET['code']);

if (isset($token['error'])) {
    die("Google Login Error: " . $token['error']);
}

$client->setAccessToken($token);
$google_service = new Google_Service_Oauth2($client);
$googleUser = $google_service->userinfo->get();
$email = $googleUser->email;
$name = $googleUser->name;
$googleId = $googleUser->id;


$stmt = mysqli_prepare($con, "SELECT * FROM users WHERE id_google=?");

mysqli_stmt_bind_param($stmt, "s", $googleId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) > 0){

    $user = mysqli_fetch_assoc($result);
    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $user_id = (int)$user['id_user'];
    validations($con, $user_id);
    header("Location: ../dashboard/dashboard.php");
    exit;
}

////////////////

$stmt = mysqli_prepare($con,
    "SELECT * FROM users WHERE email=?"
);

mysqli_stmt_bind_param($stmt,"s",$email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

if(mysqli_num_rows($result) > 0){

    $user = mysqli_fetch_assoc($result);

    $stmt = mysqli_prepare($con,
        "UPDATE users
         SET id_google=?
         WHERE id_user=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "si",
        $googleId,
        $user['id_user']
    );

    mysqli_stmt_execute($stmt);

    $_SESSION['id_user'] = $user['id_user'];
    $_SESSION['username'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    $user_id = (int)$user['id_user'];
    validations($con, $user_id);
    header("Location: ../dashboard/dashboard.php");
    exit;
}

////////////////

$username = preg_replace('/[^a-zA-Z0-9_]/', '', explode("@", $email)[0]);
$base = preg_replace('/[^a-zA-Z0-9_]/', '', explode("@",$email)[0]);
$username = $base;
$i = 1;

while (true) {
    $stmt = mysqli_prepare($con, "SELECT id_user FROM users WHERE username=?");
    mysqli_stmt_bind_param($stmt,"s",$username);
    mysqli_stmt_execute($stmt);
    if(mysqli_num_rows(mysqli_stmt_get_result($stmt)) == 0){
        break;
    }
    $username = $base . $i;
    $i++;
}
$password = password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT);
$stmt = mysqli_prepare($con, "INSERT INTO users (username,email,password,id_google) VALUES (?,?,?,?)");
mysqli_stmt_bind_param($stmt, "ssss", $username, $email, $password, $googleId);
mysqli_stmt_execute($stmt);
$id = mysqli_insert_id($con);
$_SESSION['id_user'] = $id;
$_SESSION['username'] = $username;
$_SESSION['role'] = "member";
$user_id = (int)$id;
validations($con, $user_id);
header("Location: ../dashboard/dashboard.php");
exit;