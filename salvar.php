<?php
include 'conexao.php';

$nome = $_POST['nome'];
$preco = $_POST['preco'];

$query = "INSERT INTO produto (produtonome, produtopreco, produtostatus)
VALUES ('$nome', $preco, true)";

pg_query($conn, $query);

echo "Produto inserido!";
?>