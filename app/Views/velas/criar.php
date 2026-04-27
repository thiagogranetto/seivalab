<h1 style="font-family: 'Cinzel', serif; font-weight: 400; margin-bottom: 20px;">Cadastrar Nova Vela</h1>

<form action="index.php?entidade=vela&acao=salvar" method="POST" enctype="multipart/form-data" style="max-width: 600px;">
    
    <label style="display:block; margin-top:15px; font-weight:bold; font-size:14px;">Nome da Vela:</label>
    <input type="text" name="nome" required style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;">

    <label style="display:block; margin-top:15px; font-weight:bold; font-size:14px;">Categoria:</label>
    <select name="id_categoria" required style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;">
        <option value="">Selecione...</option>
        <?php while ($cat = $stmt_categorias->fetch(PDO::FETCH_ASSOC)) { ?>
            <option value="<?php echo $cat['id']; ?>"><?php echo $cat['nome']; ?></option>
        <?php } ?>
    </select>

    <div style="display: flex; gap: 15px;">
        <div style="flex: 1;">
            <label style="display:block; margin-top:15px; font-weight:bold; font-size:14px;">Peso (g):</label>
            <input type="number" name="peso_gramas" required style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;">
        </div>
        <div style="flex: 1;">
            <label style="display:block; margin-top:15px; font-weight:bold; font-size:14px;">Preço (R$):</label>
            <input type="number" step="0.01" name="preco" required style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;">
        </div>
    </div>

    <label style="display:block; margin-top:15px; font-weight:bold; font-size:14px;">Descrição:</label>
    <textarea name="descricao" rows="4" style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;"></textarea>

    <label style="display:block; margin-top:15px; font-weight:bold; font-size:14px;">Foto do Produto:</label>
    <input type="file" name="imagem" accept="image/*" style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px; background: #FFF;">

    <div style="margin-top: 25px;">
        <button type="submit" style="background:#111; color:#fff; padding:12px 24px; border:none; cursor:pointer; text-transform:uppercase; font-size:12px; letter-spacing:1px;">Salvar Produto</button>
        <a href="index.php?entidade=vela" style="margin-left: 15px; color:#555; text-decoration:none; font-size:14px;">Cancelar</a>
    </div>
</form>