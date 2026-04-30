<?php

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$to = "your@email.com";
$subject = "New Client Request";

$body = "Name: $name\nEmail: $email\nMessage:\n$message";

$headers = "From: $email";

mail($to, $subject, $body, $headers);

echo "Message sent successfully!";

?>