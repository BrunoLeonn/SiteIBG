<?php
echo "Diretório atual: " . __DIR__ . "<br>";

$files = scandir(__DIR__ . '/PHPMailer/src/');
echo "<pre>";
print_r($files);
echo "</pre>";
