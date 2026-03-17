<?php 

spl_autoload_register(function ($class) {
    $baseDir = __DIR__ . '/PHPMailer/src/';
    $classFile = str_replace(['\\', 'PHPMailer/'], ['/', ''], $class) . '.php';
    $file = $baseDir . $classFile;

    if (file_exists($file)) {
        require $file;
    } else {
        die("Erro: Arquivo não encontrado - $file");
    }
});


?>
