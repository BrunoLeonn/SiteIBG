<?php
session_start();

// Destrua todas as variáveis de sessão
$_SESSION = array();

// Destrua completamente a sessão
session_destroy();

// Limpe outras variáveis que possam estar armazenando dados da sessão
unset($_COOKIE[session_name()]);

// Redirecione o usuário para a página de login, configurando cabeçalhos para evitar cache
header('Cache-Control: no-cache, no-store, must-revalidate');
header('Expires: 0');
header('Pragma: no-cache');
header("Location: login_consultor.php");
exit();
?>