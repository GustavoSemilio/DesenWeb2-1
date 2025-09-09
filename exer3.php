<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Área da Pizza</title>
</head>
<body>

    <h1>Calcular a Área da Pizza</h1>

    
    <form method="POST">
        <label for="raio">Raio (cm):</label>
        <input type="number" id="raio" name="raio" required>
        <button type="submit">Calcular</button>
    </form>

    <?php
    
    if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['raio'])) {
        $raio = $_POST['raio']; 
        $area = pi() * ($raio * $raio);  
        echo "Área da pizza: " . number_format($area, 2) . " cm²";  
    }
    ?>

</body>
</html>
