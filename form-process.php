<?php
// Form Processing Script
// Handles contact form submissions via AJAX

header('Content-Type: text/plain; charset=utf-8');

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    echo "Invalid request method.";
    exit;
}

// Collect and sanitize form data
$fname   = isset($_POST['fname'])   ? trim(strip_tags($_POST['fname']))   : '';
$lname   = isset($_POST['lname'])   ? trim(strip_tags($_POST['lname']))   : '';
$email   = isset($_POST['email'])   ? trim(strip_tags($_POST['email']))   : '';
$phone   = isset($_POST['phone'])   ? trim(strip_tags($_POST['phone']))   : '';
$message = isset($_POST['message']) ? trim(strip_tags($_POST['message'])) : '';

// Validate required fields
if (empty($fname) || empty($lname) || empty($email)) {
    echo "Please fill in all required fields.";
    exit;
}

// Validate email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo "Please enter a valid email address.";
    exit;
}

// Configuration - Update these values
$to_email = "info@yourdomain.com"; // Change to your email address
$subject  = "New Contact Form Submission from " . $fname . " " . $lname;

// Build email body
$body  = "You have received a new message from the website contact form.\n\n";
$body .= "Name: " . $fname . " " . $lname . "\n";
$body .= "Email: " . $email . "\n";
$body .= "Phone: " . $phone . "\n\n";
$body .= "Message:\n" . $message . "\n";

// Email headers
$headers  = "From: " . $email . "\r\n";
$headers .= "Reply-To: " . $email . "\r\n";
$headers .= "X-Mailer: PHP/" . phpversion();

// Send email
$mail_sent = @mail($to_email, $subject, $body, $headers);

if ($mail_sent) {
    echo "success";
} else {
    echo "There was an error sending your message. Please try again later.";
}
?>