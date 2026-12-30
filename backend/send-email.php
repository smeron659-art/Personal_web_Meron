
<?php

use PHPMailer\PHPMailer\PHPMailer;

require __DIR__ . '/../vendor/autoload.php';

$config = require __DIR__ . '/config.php';

$name = trim($_POST["name"] ?? "");
$email = trim($_POST["email"] ?? "");
$subject = trim($_POST["subject"] ?? "");
$message = trim($_POST["message"] ?? "");

if ($name === "" || $email === "" || $subject === "" || $message === "") {
    exit("Please fill in all fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Please enter a valid email address.");
}

$mail = new PHPMailer(true);

try {

    $mail->isSMTP();
    $mail->Host = $config["smtp_host"];
    $mail->SMTPAuth = true;
    $mail->Username = $config["smtp_username"];
    $mail->Password = $config["smtp_password"];
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = $config["smtp_port"];

    $mail->setFrom($config["smtp_username"], "Portfolio Website");
    $mail->addAddress($config["receiver_email"]);
    $mail->addReplyTo($email, $name);

    $mail->Subject = $subject;
    $mail->Body = "
        Name: $name
        Email: $email
        Message: $message
    ";

    $mail->send();

    echo "Your message has been sent successfully!";

} catch (Exception $e) {

    echo "Email Error: " . $mail->ErrorInfo;
}

?>
