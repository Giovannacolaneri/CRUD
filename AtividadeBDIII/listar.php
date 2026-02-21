<?php
include 'conexao.php';

$aluno = 1;

$sql = "SELECT c.nome
        FROM cursos c
        JOIN aluno_curso ac ON c.id = ac.curso_id
        WHERE ac.aluno_id = $aluno";

$result = $conn->query($sql);

while ($row = $result->fetch_assoc()) {
    echo $row['nome'] . "<br>";
}
?>