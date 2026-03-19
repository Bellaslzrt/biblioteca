<?php include("conexao.php"); ?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Biblioteca</title>

<link href="https://fonts.googleapis.com/css2?family=Poppins&display=swap" rel="stylesheet">

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Poppins', sans-serif;
    background: #121212;
    color: white;
}

/* TOPO */
.header {
    background: #000;
    padding: 15px;
    text-align: center;
    font-weight: bold;
    font-size: 20px;
}

/* MENU */
.menu {
    display: flex;
    justify-content: center;
    background: #111;
}

.menu a {
    padding: 12px 20px;
    color: white;
    text-decoration: none;
}

.menu a:hover {
    background: #1db954;
    color: black;
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 15px;
    padding: 20px;
}

/* CARDS */
.card {
    background: #222;
    padding: 15px;
    border-radius: 10px;
}

/* INPUT */
input {
    width: 100%;
    padding: 10px;
    margin: 5px 0;
    border: none;
}

/* BOTÃO */
button {
    width: 100%;
    padding: 12px;
    background: #1db954;
    border: none;
    font-weight: bold;
    cursor: pointer;
}

/* TABELA */
table {
    width: 100%;
    margin-top: 10px;
    border-collapse: collapse;
}

th {
    background: #1db954;
    color: black;
}

td {
    padding: 10px;
    border-bottom: 1px solid #444;
}
</style>

</head>
<body>

<div class="header">BIBLIOTECA</div>

<div class="menu">
    <a href="#">Início</a>
    <a href="#">Livros</a>
</div>

<div class="grid">

    <!-- CADASTRO -->
    <div class="card">
        <h2>Cadastrar Livro</h2>

        <form action="salvar.php" method="POST">
            <input type="text" name="titulo" placeholder="Título" required>
            <input type="text" name="autor" placeholder="Autor" required>
            <input type="text" name="aluno" placeholder="Aluno" required>
            <input type="date" name="data_leitura">
            <button type="submit">Cadastrar</button>
        </form>
    </div>

    <!-- LISTA -->
    <div class="card" style="grid-column: span 2;">
        <h2>Lista de Livros</h2>

        <table>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Autor</th>
                <th>Aluno</th>
                <th>Data</th>
            </tr>

            <?php
            $stmt = $pdo->query("SELECT * FROM livros ORDER BY id DESC");

            while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
                echo "<tr>
                    <td>{$row['id']}</td>
                    <td>{$row['titulo']}</td>
                    <td>{$row['autor']}</td>
                    <td>{$row['aluno']}</td>
                    <td>{$row['data_leitura']}</td>
                </tr>";
            }
            ?>
        </table>
    </div>

</div>

</body>
</html>