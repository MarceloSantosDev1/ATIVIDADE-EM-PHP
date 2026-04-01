<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = pg_connect("host=localhost dbname=produtos user=postgres password=123456");

if (!$conn) {
    die("Erro na conexão com o PostgreSQL!");
}
?>