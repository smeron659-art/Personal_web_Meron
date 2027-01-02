<?php

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Use the contact form to send a message.");
}

$name = isset($_POST["name"]) && is_string($_POST["name"]) ? trim($_POST["name"]) : "";
$email = isset($_POST["email"]) && is_string($_POST["email"]) ? trim($_POST["email"]) : "";
$subject = isset($_POST["subject"]) && is_string($_POST["subject"]) ? trim($_POST["subject"]) : "";
$message = isset($_POST["message"]) && is_string($_POST["message"]) ? trim($_POST["message"]) : "";

if ($name === "" || $email === "" || $subject === "" || $message === "") {
    http_response_code(400);
    exit("Please fill in all fields.");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    exit("Please enter a valid email address.");
}

try {
    $pdo = require __DIR__ . '/table.php';
    $statement = $pdo->prepare(
        "INSERT INTO contact_messages (name, email, subject, message)
         VALUES (:name, :email, :subject, :message)"
    );
    $statement->execute([
        ":name" => $name,
        ":email" => $email,
        ":subject" => $subject,
        ":message" => $message
    ]);
} catch (PDOException $e) {
    error_log("Contact message save failed: " . $e->getMessage());
    http_response_code(500);
    exit("Your message could not be saved. Please try again later.");
}

echo "Your message was saved successfully.";
