
<?php

$pdo = require_once "connection.php";

$pdo->exec("USE personal");

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $subject = trim($_POST["subject"]);
    $message = trim($_POST["message"]);

    if ($name == "" || $email == "" || $subject == "" || $message == "") {
        exit("Please fill in all fields.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        exit("Please enter a valid email address.");
    }

    $sql = "INSERT INTO contact_messages (name, email, subject, message)
            VALUES (:name, :email, :subject, :message)";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ":name" => $name,
        ":email" => $email,
        ":subject" => $subject,
        ":message" => $message
    ]);

    echo "Your message was saved successfully.";

} else {
    exit("Please use the contact form.");
}

