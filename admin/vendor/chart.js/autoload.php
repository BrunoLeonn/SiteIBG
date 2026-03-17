<?php 

spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/PHPMailer/src/';
    $file = $baseDir . str_replace('PHPMailer\\', '', $class) . '.php';
    if (file_exists($file)) {
        require $file;
    }
});

?>
