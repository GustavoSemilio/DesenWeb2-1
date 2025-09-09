<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Soma de Dois Números</title>
</head>
<body>

    <h1>Soma de A e B</h1>

    <form method="POST">
        Número A: <input type="number" name="a" required>
        Número B: <input type="number" name="b" required>
        <button type="submit">Somar</button>
    </form>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $a = $_POST['a'];
        $b = $_POST['b'];
        echo "Resultado: " . ($a + $b);
    }
    ?>

</body>
</html>
