<h1>Categorias - Seiva Lab</h1>

<a href="index.php?acao=criar" class="btn" style="display:inline-block; margin-bottom: 20px; background:#111; color:#fff; padding:10px 20px; text-decoration:none;">Nova Categoria</a> 

<table style="width: 100%; border-collapse: collapse; text-align: left;">
    <thead>
        <tr style="border-bottom: 2px solid #EEE;">
            <th style="padding: 15px;">ID</th>
            <th style="padding: 15px;">Nome</th>
            <th style="padding: 15px;">Descrição</th>
            <th style="padding: 15px;">Ações</th>
        </tr>
    </thead>
    <tbody>
        <?php
        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
            echo "<tr style='border-bottom: 1px solid #EEE;'>";
            echo "<td style='padding: 15px;'>" . $row['id'] . "</td>";
            echo "<td style='padding: 15px;'>" . $row['nome'] . "</td>";
            echo "<td style='padding: 15px;'>" . $row['descricao'] . "</td>";
            echo "<td style='padding: 15px;'>";
            echo "<a href='index.php?acao=editar&id=" . $row['id'] . "' style='color:#555;'>Editar</a> | ";
            echo "<a href='index.php?acao=excluir&id=" . $row['id'] . "' style='color:#A00;' onclick=\"return confirm('Tem certeza que deseja excluir?');\">Excluir</a>";
            echo "</td>";
            echo "</tr>";
        }
        ?>
    </tbody>
</table>