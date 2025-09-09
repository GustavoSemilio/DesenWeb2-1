<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Divisão de A por B</title>
</head>
<body>

    <h1>Divisão de A por B</h1>

    <form method="POST">
        A: <input type="number" name="a" required>
        B: <input type="number" name="b" required>
        <button type="submit">Dividir</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = $_POST['a'];
        $b = $_POST['b'];
        echo "Resultado: " . ($a / $b);
    }
    ?>

</body>
</html>
