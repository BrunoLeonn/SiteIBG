


<?php
include "include.php"; 

$tabela = "plano_aula"; // Substitua pelo nome da sua tabela

$sql = "SHOW COLUMNS FROM $tabela";
$result = mysqli_query($conn, $sql);

if (!$result) {
    die("Erro na consulta: " . mysqli_error($conn));
}

echo "<h3>Campos da Tabela: $tabela</h3>";
echo "<ul>";

while ($row = mysqli_fetch_assoc($result)) {
    echo "<li>" . $row['Field'] . " - " . $row['Type'] . "</li>";
}

echo "</ul>";

mysqli_free_result($result);
mysqli_close($conn);
?>



