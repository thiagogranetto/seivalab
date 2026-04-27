<h1 style="font-family: 'Cinzel', serif; font-weight: 400; margin-bottom: 20px;">Editar Vela</h1>

<form action="index.php?entidade=vela&acao=atualizar" method="POST" style="max-width: 600px;">
    <input type="hidden" name="id" value="<?php echo $vela->id; ?>">

    <label style="display:block; margin-top:15px; font-weight:bold;">Nome da Vela:</label>
    <input type="text" name="nome" value="<?php echo $vela->nome; ?>" required style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;">

    <label style="display:block; margin-top:15px; font-weight:bold;">Categoria:</label>
    <select name="id_categoria" required style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;">
        <?php while ($cat = $stmt_categorias->fetch(PDO::FETCH_ASSOC)) { 
            $selecionado = ($cat['id'] == $vela->id_categoria) ? "selected" : "";
        ?>
            <option value="<?php echo $cat['id']; ?>" <?php echo $selecionado; ?>><?php echo $cat['nome']; ?></option>
        <?php } ?>
    </select>

    <div style="display: flex; gap: 15px;">
        <div style="flex: 1;">
            <label style="display:block; margin-top:15px; font-weight:bold;">Peso (g):</label>
            <input type="number" name="peso_gramas" value="<?php echo $vela->peso_gramas; ?>" required style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;">
        </div>
        <div style="flex: 1;">
            <label style="display:block; margin-top:15px; font-weight:bold;">Preço (R$):</label>
            <input type="number" step="0.01" name="preco" value="<?php echo $vela->preco; ?>" required style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;">
        </div>
    </div>

    <label style="display:block; margin-top:15px; font-weight:bold;">Descrição:</label>
    <textarea name="descricao" rows="4" style="width:100%; padding:10px; border:1px solid #CCC; margin-top:5px;"><?php echo $vela->descricao; ?></textarea>

    <div style="margin-top: 25px;">
        <button type="submit" style="background:#111; color:#fff; padding:12px 24px; border:none; cursor:pointer; text-transform:uppercase;">Atualizar Produto</button>
        <a href="index.php?entidade=vela" style="margin-left: 15px; color:#555; text-decoration:none;">Cancelar</a>
    </div>
</form>