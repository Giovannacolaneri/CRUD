<?php
include 'conexao.php';

$aluno = 1;
$cursoAntigo = 1;
$cursoNovo = 2;

$sql = "UPDATE aluno_curso
        SET curso_id = $cursoNovo
        WHERE aluno_id = $aluno AND curso_id = $cursoAntigo";

$conn->query($sql);

echo "Atualizado!";
?>