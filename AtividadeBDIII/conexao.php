<?php
$conn = new mysqli("localhost", "root", "", "bdescola");

if ($conn->connect_error) {
    die("Erro: " . $conn->connect_error);
}
?>