<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nova Categoria - Seiva Lab</title>
</head>
<body>
    <h1>Cadastrar Nova Categoria</h1>
    
    <form action="index.php?acao=salvar" method="POST">
        <label>Nome da Categoria (Ex: Amadeirado):</label><br>
        <input type="text" name="nome" required><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" rows="4" cols="40"></textarea><br><br>

        <button type="submit">Salvar Categoria</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>