<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Nova Seleção</title>
</head>
<body>
    <h1>Nova Seleção:</h1>
    <form method="post" action="index.php?action=novo">
        <p>
            <label>Nome:</label>
            <input type="text" name="nome" required>
        </p>
        <p>
            <label>Grupo:</label>
            <input type="text" name="grupo" required>
        </p>
        <p>
            <label>Títulos:</label>
            <input type="number" name="titulos" required>
        </p>
        <p>
            <label>Data de Criação:</label>
            <input type="text" name="data_criacao" required>
        </p>
        <button type="submit">Salvar Seleção</button>
        <a href="index.php">Voltar para a Lista</a>
    </form>
</body>
</html>