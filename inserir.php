<form action="salvar.php" method="post">
    Nome: <input type="text" name="produtonome" required><br><br>
    Preço: <input type="number" name="produtopreco" step="0.01" required><br><br>
    Status: 
    <select name="produtostatus">
        <option value="1">Ativo</option>
        <option value="0">Desativado</option>
    </select><br><br>
    <input type="submit" value="Salvar">
</form>
<br>
<a href="produtos.php">Voltar à lista</a>