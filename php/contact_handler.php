<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect and sanitize input data
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $organization = htmlspecialchars(trim($_POST['organization']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $type = htmlspecialchars(trim($_POST['type']));
    $message = htmlspecialchars(trim($_POST['message']));

    // Validate required fields
    if (empty($name) || empty($email) || empty($type) || empty($message)) {
        http_response_code(400);
        echo "Please fill in all required fields.";
        exit;
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        http_response_code(400);
        echo "Please provide a valid email address.";
        exit;
    }

    // Prepare email
  $to = "help@sankatsaathi.org"; // all form submissions go here

    $subject = "New Partnership Inquiry from $name";
    
    // Create a more detailed email body
    $body = "New Partnership Inquiry\n\n";
    $body .= "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Organization: $organization\n";
    $body .= "Phone: $phone\n";
    $body .= "Partnership Type: $type\n";
    $body .= "Message:\n$message\n";

    // Better headers for email delivery
$headers = "From: no-reply@sankatsaathi.org\r\n"; // must be from your domain
$headers .= "Reply-To: $email\r\n";              // user email from form
$headers .= "MIME-Version: 1.0\r\n";
$headers .= "Content-Type: text/plain; charset=UTF-8\r\n";



    // Try to send email
    $mail_sent = mail($to, $subject, $body, $headers);
    
    // Log for debugging (you can check this in your server's error log)
    error_log("Mail sent: " . ($mail_sent ? "SUCCESS" : "FAILED"));
    error_log("To: $to");
    error_log("Subject: $subject");
    error_log("Headers: $headers");
    
    if ($mail_sent) {
        http_response_code(200);
        echo "Thank you for your inquiry! We will get back to you soon.";
    } else {
        // Log additional error information
        error_log("Mail error: " . print_r(error_get_last(), true));
        http_response_code(500);
        echo "There was an error sending your message. Please try again later.";
    }
} else {
    http_response_code(405);
    echo "Method not allowed.";
}
?>
