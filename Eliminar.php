<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <link rel="stylesheet" href="style.css">
<body>
    <?php
    $id = $_GET['id'];
    $conexion = new mysqli("localhost","root","","Pr2");

    $consultar = mysqli_query($conexion,"DELETE FROM Cine WHERE id = '$id'");
    header('location: Buscar.php');
    ?>
</body>
</html>