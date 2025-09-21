<?php
//echo phpinfo();
// Recipient's email address
$to = "ramakantv24@gmail.com";

// Subject of the email
$subject = "Test Email";

// Message content
$message = "Hello, this is a test email sent from PHP.";

// Headers
$headers = "From: rohitbk66@gmail.com" . "\r\n" .
           "Reply-To: rohitbk66@gmail.com" . "\r\n" .
           "X-Mailer: PHP/" . phpversion();

// Send the email
if (mail($to, $subject, $message, $headers)) {
    echo "Email sent successfully.";
} else {
    echo "Failed to send email.";
}
?>