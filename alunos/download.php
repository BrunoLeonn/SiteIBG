<?php
if (isset($_GET['file'])) {
     $file = urldecode($_GET['file']); // Decodifica a URL corretamente
    $filepath ="https://institutobrunogaspar.com.br/professor/' " . $file;

    if (file_exists($filepath)) {
        // Definir cabeçalhos para download forçado
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        header('Expires: 0');
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        header('Content-Length: ' . filesize($filepath));
        readfile($filepath);
        exit;
    } else {
        echo "Arquivo não encontrado.";
    }
} else {
    echo "Nenhum arquivo especificado.";
	
}
?>
