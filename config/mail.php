<?php
require '../config/email-config.php';
require '../PHPMailer/src/Exception.php';
require '../PHPMailer/src/PHPMailer.php';
require '../PHPMailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function sendVerificationEmail($email, $code)
{
    $mail = new PHPMailer(true);

    try{

        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USER;
        $mail->Password = MAIL_PASS;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port = MAIL_PORT;

        $mail->setFrom(
            'givemetask.services@gmail.com',
            'Give Me Task'
        );

        $mail->addAddress($email);

        $mail->isHTML(true);

        $mail->Subject = 'Email Verification';

        $mail->Body = "
        <h2>Hello,</h2>

        <p>Your verification code is</p>

        <h1>$code</h1>

        <p>This code expires in <b>5 minutes.</b></p>
        <p>If you didn't request this email, you can safely ignore it.</p>
        <p>Thanks,</p>
        <p>Give Me Task Team</p>
        ";

        return $mail->send();

    }catch(Exception $e){

        return false;

    }

}