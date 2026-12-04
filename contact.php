<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method.']);
    exit;
}

// Sanitize inputs
$name = htmlspecialchars(trim($_POST['name'] ?? ''), ENT_QUOTES, 'UTF-8');
$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
$message = htmlspecialchars(trim($_POST['message'] ?? ''), ENT_QUOTES, 'UTF-8');

// Validate fields
if (empty($name) || empty($email) || empty($message)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo json_encode(['status' => 'error', 'message' => 'Please enter a valid email address.']);
    exit;
}

// Save submission to a local text file (works out-of-the-box on XAMPP/WAMP)
$timestamp = date('Y-m-d H:i:s');
$entry = "[$timestamp] Name: $name | Email: $email\nMessage: $message\n" . str_repeat('-', 50) . "\n";

if (file_put_contents('messages.txt', $entry, FILE_APPEND | LOCK_EX) !== false) {
    // Optional: Uncomment the lines below when hosting on a live server with mail configured
    // $to = "your-email@example.com";
    // $subject = "Portfolio Contact from $name";
    // $headers = "From: $email";
    // mail($to, $subject, $message, $headers);

    echo json_encode(['status' => 'success', 'message' => 'Message sent successfully!']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Failed to save message. Check folder permissions.']);
}
?>