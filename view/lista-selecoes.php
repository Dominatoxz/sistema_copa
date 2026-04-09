<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Seleções</title>
</head>
<body>
    <h1>Seleções:</h1>
    <table border=1>
        <thead>
            <tr>
                <th>Nome</th>
                <th>Grupo</th>
                <th>Títulos</th>
                <th>Data de Criação</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($selecoes as $selecao):?>
            <tr>
                <td><?= htmlspecialchars($selecao['nome'])?></td>
                <td><?= htmlspecialchars($selecao['grupo'])?></td>
                <td><?= htmlspecialchars($selecao['titulos'])?></td>
                <td><?= htmlspecialchars($selecao['data_criacao'])?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p><a href="index.php?action=novo"> Adicionar nova seleção ➕</a></p>
</body>
</html>