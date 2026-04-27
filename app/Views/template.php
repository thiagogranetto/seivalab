<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seiva Lab - Estúdio de Aromas</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@400;600&family=Inter:wght@300;400;500&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

    <header class="site-header">
        <div class="header-container">
            <a href="index.php" class="logo">SEIVA LAB</a>
            <nav class="nav-links">
                <a href="index.php?entidade=categoria">Categorias</a>
                <a href="index.php?entidade=vela">Catálogo</a>
            </nav>
        </div>
    </header>

    <main class="site-content">
        <?php require_once $conteudo; ?>
    </main>

</body>
</html>