<?php
session_start();

if(!isset($_SESSION['register'])){
    header("Location: register.php");
    exit;
}

$email = $_SESSION['register']['email'];
?>

<!DOCTYPE html>
<html lang="en">

<head>

<meta charset="UTF-8">

<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Email Verification</title>

<link rel="stylesheet" href="../assets/css/global/global.css">

<link rel="stylesheet" href="css/login.css">

<link rel="stylesheet" href="css/auth-body.css">

<link rel="stylesheet" href="css/verify.css">

</head>

<body>

<div class="verify-container">

    <div class="verify-card">

        <?php include '../assets/icons/logo.html'; ?>

        <h1>Verify Your Email</h1>

        <p>

            We've sent a verification code to

            <br>

            <strong><?= htmlspecialchars($email) ?></strong>

        </p>

        <form action="verify-process.php" method="POST">

            <div class="code-boxes">

                <?php for($i=1;$i<=6;$i++): ?>

                    <input

                        type="text"

                        maxlength="1"

                        class="code-input"

                        name="code[]"

                        autocomplete="off"

                        required>

                <?php endfor; ?>

            </div>

            <button type="submit" class="btn-login-form">

                Verify

            </button>

        </form>

        <div class="resend">

            Didn't receive the code?

            <br>

            <a href="resend-code.php">

                Resend Code

            </a>

        </div>

    </div>

</div>

<script src="js/verify.js"></script>

</body>

</html>