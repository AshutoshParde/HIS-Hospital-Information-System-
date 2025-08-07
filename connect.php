<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize and validate input
    $name = htmlspecialchars(trim($_POST['name']));
    $email = htmlspecialchars(trim($_POST['email']));
    $message = htmlspecialchars(trim($_POST['message']));

    if (!empty($name) && !empty($email) && !empty($message) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Set the recipient email address
        $to = 'medihelp@gmail.com'; // Change this to your email address
        $subject = 'New Contact Us Message';
        
        // Create the email content
        $body = "Name: $name\n";
        $body .= "Email: $email\n\n";
        $body .= "Message:\n$message\n";

        // Set the email headers
        $headers = "From: $name <$email>\r\n";
        $headers .= "Reply-To: $email\r\n";

        // Send the email
        if (mail($to, $subject, $body, $headers)) {
            echo "Thank you for contacting us, $name. We will get back to you soon!";
        } else {
            echo "Oops! Something went wrong. Please try again later.";
        }
    } else {
        echo "Please fill in all fields with valid information.";
    }
} else {
    echo "Invalid request.";
}
?>
