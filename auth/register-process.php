<?php 
session_start();
include '../config/connection.php';

if(isset($_POST['register'])){
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $verification = trim($_POST['verification']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    if(empty($username) || empty($email) || empty($verification) || empty($password) || empty($confirm_password)){
        header("Location: register.php?error=hollow". "&username=" . urlencode($username)
    . "&email=" . urlencode($email));
        exit;
    }

    if($password !== $confirm_password){
        header("Location: register.php?error=password_match". "&username=" . urlencode($username)
    . "&email=" . urlencode($email). "&verification=" . urlencode($verification));
        exit;
    }

    if(
        !isset($_SESSION['verification_code']) ||
        !isset($_SESSION['verification_email'])
    ){
        header("Location: register.php?error=verify_first". "&username=" . urlencode($username)
    . "&email=" . urlencode($email));
        exit;
    }

    if($_SESSION['verification_email'] != $email){
        header("Location: register.php?error=email_changed". "&username=" . urlencode($username)
    . "&email=" . urlencode($email));
        exit;
    }

    if($_SESSION['verification_code'] != $verification){
        header("Location: register.php?error=verification". "&username=" . urlencode($username)
    . "&email=" . urlencode($email));
        exit;
    }
    
    if(!isset($_SESSION['verification_expire']) || time() > $_SESSION['verification_expire']){
        header("Location: register.php?error=verification_expired". "&username=" . urlencode($username)
    . "&email=" . urlencode($email));
        exit;
    }

    $stmt=mysqli_prepare($con, "SELECT id_user FROM users WHERE username=?");
    mysqli_stmt_bind_param($stmt,"s",$username);
    mysqli_stmt_execute($stmt);
    $result=mysqli_stmt_get_result($stmt);
    if(mysqli_num_rows($result) > 0){ 
        header("Location: register.php?error=username". "&username=" . urlencode($username)
    . "&email=" . urlencode($email). "&verification=" . urlencode($verification));
    exit;
    }

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)){
        header("Location: register.php?error=email_invalid". "&username=" . urlencode($username)
    . "&email=" . urlencode($email). "&verification=" . urlencode($verification));
        exit;
    }

    $stmt=mysqli_prepare($con, "SELECT id_user FROM users WHERE email=?");
    mysqli_stmt_bind_param($stmt,"s",$email);
    mysqli_stmt_execute($stmt);
    $result=mysqli_stmt_get_result($stmt);

    if(mysqli_num_rows($result) > 0){
        header("Location: register.php?error=email". "&username=" . urlencode($username)
    . "&email=" . urlencode($email). "&verification=" . urlencode($verification));
        exit;
    }
    

    if(strlen($password) < 8){
        header("Location: register.php?error=password". "&username=" . urlencode($username)
    . "&email=" . urlencode($email). "&verification=" . urlencode($verification));
        exit;
    }
    if(
    !preg_match('/[A-Z]/',$password) ||
    !preg_match('/[a-z]/',$password) ||
    !preg_match('/[0-9]/',$password)
    ){
        header("Location: register.php?error=password_weak". "&username=" . urlencode($username)
    . "&email=" . urlencode($email). "&verification=" . urlencode($verification));
        exit;
    }

    if(!isset($_POST['agree_terms'])){
        header("Location: register.php?error=agree_terms". "&username=" . urlencode($username)
    . "&email=" . urlencode($email). "&verification=" . urlencode($verification));
        exit;
    }

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = mysqli_prepare($con, "INSERT INTO users (username, email, password) VALUES (?, ?, ?)");

    mysqli_stmt_bind_param($stmt, "sss", $username, $email, $hashed_password);

    if(mysqli_stmt_execute($stmt)){
        unset($_SESSION['verification_code']);
        unset($_SESSION['verification_email']);
        unset($_SESSION['verification_expire']);
        header("Location: login.php");
        exit;
    }else{
        die("Registration failed: " . mysqli_error($con));
    }

}
?>