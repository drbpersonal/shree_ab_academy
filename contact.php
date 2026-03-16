<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $message = $_POST['message'];
    mail('info@shreeabacademy.com', 'Contact Form', "From: $name <$email>\n$message");
    echo "Message sent!";
}
?>
<button onclick="history.back()" class="back-btn">← Back</button>
