<div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
    <h1 style="font-family: 'Cinzel', serif; font-size: 32px; font-weight: 400;">Coleção Escultural</h1>
    <a href="index.php?entidade=vela&acao=criar" style="background:#111; color:#fff; padding:12px 24px; text-decoration:none; text-transform: uppercase; font-size: 12px; letter-spacing: 1px;">Cadastrar Nova Vela</a>
</div>

<div class="produtos-grid">
    <?php
    // Laço que monta os cartões da Orion Homes
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    ?>
        <div class="produto-card">
            
            <div class="produto-img" style="padding: 0; overflow: hidden; background: #F5F5F5;">
                <?php if(!empty($row['imagem'])): ?>
                    <img src="public/img/velas/<?php echo $row['imagem']; ?>" alt="<?php echo $row['nome']; ?>" style="width: 100%; height: 100%; object-fit: cover; transition: 0.5s ease;">
                <?php else: ?>
                    <div style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; color: #AAA; font-size: 12px; letter-spacing: 1px;">SEM FOTO</div>
                <?php endif; ?>
            </div>
            <div class="produto-categoria">
                <?php echo $row['nome_categoria']; ?> | <?php echo $row['peso_gramas']; ?>g
            </div>
            
            <div class="produto-nome">
                <?php echo $row['nome']; ?>
            </div>
            
            <div class="produto-preco">
                R$ <?php echo number_format($row['preco'], 2, ',', '.'); ?>
            </div>
            
            <div style="margin-top: 15px;">
                <a href="index.php?entidade=vela&acao=editar&id=<?php echo $row['id']; ?>" style="color:#888; font-size:12px; text-decoration:none;">Editar</a> | 
                <a href="index.php?entidade=vela&acao=excluir&id=<?php echo $row['id']; ?>" style="color:#A00; font-size:12px; text-decoration:none;" onclick="return confirm('Excluir esta vela?');">Excluir</a>
            </div>
        </div>
    <?php
    }
    ?>
</div>