<?php
include("conexao.php");

$titulo = $_POST['titulo'];
$autor = $_POST['autor'];
$aluno = $_POST['aluno'];
$data = $_POST['data_leitura'];

$sql = "INSERT INTO livros (titulo, autor, aluno, data_leitura)
        VALUES (?, ?, ?, ?)";

$stmt = $pdo->prepare($sql);
$stmt->execute([$titulo, $autor, $aluno, $data]);

header("Location: index.php");