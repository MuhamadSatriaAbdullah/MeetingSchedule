<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/auth-body.css">
    <link rel="stylesheet" href="css/auth-responsive.css">
</head>
<body>
    <!-- <div class="auth-container">
        <div class="logo">
        <img src="../../assets/images/logo.png" alt="GMTask Logo">
        <?php 
        // include '../assets/icons/logo.html' 
        ?>
        <h3>Give Me Task</h3>
    </div> -->
    <div class="container">
        <div class="auth-log">
            <form action="login-process.php" method="post">
            <div class="form">
                <div class="form-field">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <?php include '../assets/icons/user.html'; ?>
                        </span>
                        <input type="text" id="username" name="username" placeholder="Enter your username" autocomplete="current-username" >
                    </div>
                    <?php if(isset($_GET['error'])): ?>
                        <div class="error">
                            Username or password is incorrect
                        </div>
                    <?php endif; ?>
                </div>
                <div class="form-field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <?php include '../assets/icons/lock.html'; ?>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Enter your password" autocomplete="current-password" >
                        <button type="button" class="toggle-pass" aria-label="Show password" id="togglePassword">
                        <div class="icon-eye-svg">
                            <span class="icon-eye">
                            <?php include '../assets/icons/eye.html'; ?>
                            </span>
                            <span class="icon-eye-off">
                                <?php include '../assets/icons/eye-off.html'; ?>
                            </span>
                        </div>
                        </button>
                    </div>
                </div>
                <div class="auth-checkbox">
                    <input type="checkbox">
                    <label for="checkbox">Remember Me</label>
                    <!-- <a href="">Forgot Password?</a> -->
                </div>
                <button class="btn-login-form" type="submit">Login</button>
                <div class="auth-field">
                    <div class="line"></div>
                    <span>Or Continue With</span>
                    <div class="line"></div>
                </div>
                <?php
                    require '../config/google-config.php';
                    ?>
                    <a class="btn-form" href="<?= $client->createAuthUrl(); ?>">
                        <?php include '../assets/icons/goggle.html'; ?>
                        Sign with Google
                    </a>
                <div class="auth-field">
                    <p>Don't have an account? <a href="../auth/register.php">Register</a></p>
                </div>
            </div>
            </form>
        </div>
    </div>
    </div>
    <script src="js/login.js"></script>
</body>
</html>