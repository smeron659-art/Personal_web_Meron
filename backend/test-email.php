<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require __DIR__ . '/../vendor/autoload.php';

// Load Gmail settings
$config = require __DIR__ . '/config.php';

// Create PHPMailer object
$mail = new PHPMailer(true);

try {

    // Configure SMTP
    $mail->isSMTP();

    $mail->Host = $config["smtp_host"];
    $mail->SMTPAuth = true;

    $mail->Username = $config["smtp_username"];
    $mail->Password = $config["smtp_password"];

    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $config["smtp_port"];

    // Sender and receiver
    $mail->setFrom(
        $config["smtp_username"],
        "My Portfolio Website"
    );

    $mail->addAddress($config["receiver_email"]);

    // Email content
    $mail->isHTML(true);
    $mail->Subject = "PHP Email Connection Test";
    $mail->Body = "Congratulations! Your PHP website can send emails using Gmail.";

    $mail->AltBody = "Your PHP website can send emails using Gmail.";

    // Send email
    $mail->send();

    echo "Email sent successfully!";

} catch (Exception $e) {

    echo "Email could not be sent. Error: " . $mail->ErrorInfo;

}

?>