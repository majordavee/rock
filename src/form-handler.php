<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Sanitize and validate inputs
    $name = htmlspecialchars(trim($_POST['name']));
    $visitor_email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $subject = htmlspecialchars(trim($_POST['subject']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!filter_var($visitor_email, FILTER_VALIDATE_EMAIL)) {
        echo "Invalid email format.";
        exit();
    }

    // Email settings
    $email_from = 'info@rockfoundation.ac.zw'; // Replace with your domain email
    $email_subject = 'New Contact Form Submission';
    $email_body = "Name: $name\n".
                  "Email: $visitor_email\n".
                  "Subject: $subject\n".
                  "Message:\n$message";

    $to = 'rockfoundationoffice@gmail.com';
    
    $headers = "From: $email_from\r\n";
    $headers .= "Reply-To: $visitor_email\r\n";

    if (mail($to, $email_subject, $email_body, $headers)) {
        header("Location: thank-you.html");
        exit();
    } else {
        echo "Sorry, something went wrong. Please try again later.";
    }
} else {
    echo "Access denied.";
}
?>
