<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = trim(htmlspecialchars($_POST['name']));
    $email   = trim($_POST['email']);
    $phone   = trim(htmlspecialchars($_POST['phone']));
    $message = trim(htmlspecialchars($_POST['message']));

    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email address.");
    }

    $to = "sumiramsairealtors2@gmail.com";
    $subject = "New Inquiry Received (Dholera)";

    $body = "Name: $name\n";
    $body .= "Email: $email\n";
    $body .= "Phone: $phone\n\n";
    $body .= "Message:\n$message";

    // Send mail from your domain
    $headers  = "From: noreply@yourdomain.com\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (mail($to, $subject, $body, $headers)) {

        echo "<script>
            alert('Thank you! Inquiry submitted successfully.');
            window.location='index.php';
        </script>";

    } else {

        echo "<script>
            alert('Sorry! Email could not be sent.');
            history.back();
        </script>";

    }
}
?>