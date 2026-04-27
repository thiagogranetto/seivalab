<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Editar Categoria - Seiva Lab</title>
</head>
<body>
    <h1>Editar Categoria</h1>
    
    <form action="index.php?acao=atualizar" method="POST">
        <input type="hidden" name="id" value="<?php echo $categoria->id; ?>">

        <label>Nome da Categoria:</label><br>
        <input type="text" name="nome" value="<?php echo $categoria->nome; ?>" required><br><br>

        <label>Descrição:</label><br>
        <textarea name="descricao" rows="4" cols="40"><?php echo $categoria->descricao; ?></textarea><br><br>

        <button type="submit">Atualizar Categoria</button>
        <a href="index.php">Cancelar</a>
    </form>
</body>
</html>