<?php
session_start();
require '../config/mail.php';

$email = trim($_POST['email']);

if(empty($email)){
    exit("Email required.");
    }
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("invalid_email");
}

$domain = substr(strrchr($email, "@gmail.com"), 1);

if (!checkdnsrr($domain, "MX")) {
    exit("invalid_domain");
}

$code = random_int(100000,999999);
if (sendVerificationEmail($email, $code)) {
    $_SESSION['verification_code'] = $code;
    $_SESSION['verification_email'] = $email;
    $_SESSION['verification_expire'] = time() + 300;
    echo "success";
}else{
    echo "Failed sending email.";
}
?>