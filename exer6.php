<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Juro Simples</title>
</head>
<body>

    <h1>Cálculo de Juro Simples</h1>

    <form method="POST">
        Capital: <input type="number" name="capital" required>
        Taxa (%): <input type="number" name="taxa" required>
        Tempo (anos): <input type="number" name="tempo" required>
        <button type="submit">Calcular Juros</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $capital = $_POST['capital'];
        $taxa = $_POST['taxa'] / 100; 
        $tempo = $_POST['tempo'];
        $juros = $capital * $taxa * $tempo;
        echo "Juro Simples: R$ " . number_format($juros, 2);
    }
    ?>

</body>
</html>
