<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Seleções</title>
</head>
<body>
    <h1>Seleções:</h1>
    <p><a href="index.php?action=novo"> Adicionar nova seleção ➕</a></p>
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
            <?php foreach ($times as $time): ?>
                <tr>
                    <td><?= htmlspecialchars($time['nome'])?></td>
                    <td><?= htmlspecialchars($time['grupo'])?></td>
                    <td><?= htmlspecialchars($time['titulos'])?></td>
                    <td><?= htmlspecialchars($time['data_criacao'])?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>