<?php
include("../include.php");

if (isset($_GET['idturma'])) {
    $idturma = intval($_GET['idturma']);

    $query = "SELECT idaluno, nomealuno, status 
              FROM tabaluno 
              WHERE idturma = $idturma 
              ORDER BY nomealuno";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $nomealuno = utf8_encode($row['nomealuno']);
            $status = utf8_encode($row['status']);
            ?>
            
            <li class='list-group-item' style='font-size: 12px;'>
                <div class="d-flex justify-content-between">
                    <span><?php echo $nomealuno; ?></span>
                    <span><?php echo $status; ?></span>
                </div>
            </li>

        <?php
        }
    } else {
        echo "<li class='list-group-item'>Nenhum aluno cadastrado nesta turma.</li>";
    }
} else {
    echo "<li class='list-group-item text-danger'>ID da turma não recebido.</li>";
}
?>
