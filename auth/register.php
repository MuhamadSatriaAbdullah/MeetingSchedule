<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../assets/css/global/global.css">
    <link rel="stylesheet" href="css/auth-body.css">
    <link rel="stylesheet" href="css/auth-responsive.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <?php $error = $_GET['error'] ?? ''; ?>
    <div class="auth-container">
        <div class="logo">
        <!-- <img src="../../assets/images/logo.png" alt="GMTask Logo"> -->
        <?php include '../assets/icons/logo.html' ?>
        <h3>Give Me Task</h3>
    </div>
    <div class="container">
        <div class="auth-text">
            <div class="gradient">

            </div>

            <div class="log-text">

                <div class="left-side">

                    <div class="hero-content">

                        <h1>Create <span>Account</span></h1>

                        <h2>Join Give Me Task</h2>

                        <p>
                            Create your account and start managing your task
                            easily and efficiently
                        </p>
                        <div class="hero-image">

                            <div class="orbit orbit-1"></div>
                            <div class="orbit orbit-2"></div>
                            <div class="orbit orbit-3"></div>
                            <div class="star star-1">✦</div>
                            <div class="star star-2">✦</div>
                            <div class="star star-3">✦</div>
                            <div class="star star-4">✦</div>

                            <img src="../assets/images/img_login.png" alt="img login">

                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php 
        $username = $_GET['username'] ?? '';
        $email = $_GET['email'] ?? '';
        $verification = $_GET['verification'] ?? '';
        ?>
        <div class="auth-log">
            <form class="form" method="POST" action="register-process.php">
                <div class="form-field">
                    <label for="username">Username</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <?php include '../assets/icons/user.html'; ?>
                        </span>
                        <input type="text" id="username" name="username" placeholder="Enter your Username" autocomplete="username" value="<?= htmlspecialchars($username) ?>" required>
                    </div>
                    <?php if($error=="username"){?>
                        <p class="error">Username already exists.</p>
                    <?php } ?>
                </div>
                <div class="form-field">
                    <label for="email">Email</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <?php include '../assets/icons/email.html'; ?>
                        </span>
                        <input type="email" id="email" name="email" placeholder="Enter your Email" autocomplete="email" value="<?= htmlspecialchars($email) ?>" required>
                    </div>
                    <?php if($error=="email"){?>
                        <p class="error">Email already exists.</p>
                    <?php } ?>
                    <?php if($error=="email_changed"){?>
                        <p class="error">Email has changed. Please request a new verification code.</p>
                    <?php } ?>
                    <?php if($error=="email_invalid"){?>
                        <p class="error">Your email is invalid</p>
                    <?php } ?>
                    <?php if($error=="invalid_domain"){?>
                        <p class="error">Your domain is invalid</p>
                    <?php } ?>
                </div>
                <div class="form-field">
                    <label for="verification">Verification</label>
                    <div class="input-wrap input-wrap-verify">
                        <input type="text" id="verification" name="verification" placeholder="Please enter your verification" autocomplete="off" value="<?= htmlspecialchars($verification) ?>">
                        <button type="button" class="btn-send-verify" id="sendVerification">Send</button>
                    </div>
                    <?php if($error=="verification"){?>
                        <p class="error">Your verification code is incorrect</p>
                    <?php } ?>
                    <?php if($error=="verify_first"){?>
                        <p class="error">Your need to verify your email first</p>
                    <?php } ?>
                    <?php if($error=="verification_expired"){?>
                        <p class="error">Your code is expired</p>
                    <?php } ?>
                </div>
                <div class="form-field">
                    <label for="password">Password</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <?php include '../assets/icons/lock.html'; ?>
                        </span>
                        <input type="password" id="password" name="password" placeholder="Create your password" autocomplete="new-password" required>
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
                    <?php if($error=="password"){?>
                        <p class="error">Your password must contain 8 characters.</p>
                    <?php } ?>
                    <?php if($error=="password_weak"){?>
                        <p class="error">Password must contain at least one uppercase letter, one lowercase letter, and one number.</p>
                    <?php } ?>
                </div>
                <div class="form-field">
                    <label for="confirm_password">Confirm Password</label>
                    <div class="input-wrap">
                        <span class="input-icon" aria-hidden="true">
                            <?php include '../assets/icons/lock.html'; ?>
                        </span>
                        <input type="password" id="confirm_password" name="confirm_password" placeholder="Confirm your password" autocomplete="new-password" required>
                        <button type="button" class="toggle-pass" aria-label="Show password" id="toggleconfirmPassword">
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
                    <?php if($error=="password_match"){?>
                        <p class="error">Your password does not match</p>
                    <?php } ?>
                </div>
                    <?php if($error=="hollow"){?>
                        <p class="error">Please fill every fields.</p>
                    <?php } ?>
                <div class="auth-checkbox">
                    <input type="checkbox" id="agree_terms" name="agree_terms" value="1" required>
                    <label for="agree_terms">I agree to the <a href="#">Terms &amp; Conditions</a> and <a href="#">Privasi Policy</a></label>
                </div>
                <button type="submit" class="btn-login-form" name="register">Register</button>
                <div class="auth-field">
                    <p>Already have an account? <a href="login.php">Login</a></p>
                </div>
            </form>
        </div>
    </div>
    </div>
    <script src="js/login.js"></script>
    <script src="js/register.js"></script>
</body>
</html>