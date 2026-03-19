<?php
$host = "localhost";
$banco = "biblioteca";
$usuario = "root";
$senha = "";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$banco;charset=utf8", $usuario, $senha);
} catch(PDOException $e) {
    echo "Erro: " . $e->getMessage();
}