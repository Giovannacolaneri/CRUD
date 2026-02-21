<?php
include 'conexao.php';

$aluno = 1;
$curso = 1;

$sql = "DELETE FROM aluno_curso
        WHERE aluno_id = $aluno AND curso_id = $curso";

$conn->query($sql);

echo "Removido!";
?>