<?php
// Reject anything that isn't a normal form submission.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('HTTP/1.1 405 Method Not Allowed');
    exit;
}

/**
 * Strip CR/LF (and other control characters) from a single-line field so it
 * cannot be used to inject extra headers or SMTP commands (header injection).
 */
function sanitize_header_field($value) {
    $value = (string) $value;
    $value = str_replace(["\r", "\n", "%0a", "%0d", "%0A", "%0D"], '', $value);
    return trim($value);
}

$name = sanitize_header_field($_POST['name'] ?? '');
$visitor_email = sanitize_header_field($_POST['email'] ?? '');
$subject = sanitize_header_field($_POST['subject'] ?? '');
$message = trim(str_replace(["\r\n", "\r"], "\n", (string) ($_POST['message'] ?? '')));

// Basic required-field + format validation.
if ($name === '' || $visitor_email === '' || $subject === '' || $message === '') {
    header('HTTP/1.1 400 Bad Request');
    exit('All fields are required.');
}

if (!filter_var($visitor_email, FILTER_VALIDATE_EMAIL)) {
    header('HTTP/1.1 400 Bad Request');
    exit('Invalid email address.');
}

$email_from = 'kartikeybhatnagar.shs@gmail.com';
$to = 'prachibhatnagar.y2k@gmail.com';

$email_subject = 'New Form Submission';

$email_body = "User Name: {$name}.\n" .
    "User Email: {$visitor_email}.\n" .
    "Subject: {$subject}.\n" .
    "User Message: {$message}.\n";

$headers = "From: {$email_from}\r\n";
$headers .= "Reply-To: {$visitor_email}\r\n";
$headers .= "X-Mailer: PHP/" . phpversion() . "\r\n";

mail($to, $email_subject, $email_body, $headers);

header('Location: contact.html');
