
<?php
include 'conexao.php';

$aluno = $_POST['aluno_id'];
$curso = $_POST['curso_id'];

$sql = "INSERT INTO aluno_curso (aluno_id, curso_id)
        VALUES ($aluno, $curso)";

$conn->query($sql);

echo "Matriculado!";
?>