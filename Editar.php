<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Actualizar Ticket</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $conexion = new mysqli('localhost','root','','Pr2');
    if ($conexion->connect_error) {
        die("Conexión fallida: " . $conexion->connect_error);
    }

    $id = (int) $_POST['id'];
    $Nombre = $_POST['Nombre'];
    $Pelicula = $_POST['Pelicula'];
    $Sala = $_POST['Sala'];
    $Voletos = (int) $_POST['Voletos'];
    $Niños = $_POST['Ninos']; 
    $Cuantos = (int) $_POST['Cuantos'];

    if ($Niños == "Si") {
        $V_Adulto = $Voletos - $Cuantos;
    } else {
        $V_Adulto = $Voletos;
    }

    $F_Voleto = 0;
    $Subtotal = 0;

    switch ($Niños) {
        case 'Si':
            switch ($Sala) {
                case 'Normal':
                    $F_Voleto = ($Cuantos * 75) * 0.15;
                    $Subtotal = ($Cuantos * 75 - $F_Voleto) + ($V_Adulto * 75);
                    break;
                case '3D':
                    $F_Voleto = ($Cuantos * 110) * 0.15;
                    $Subtotal = ($Cuantos * 110 - $F_Voleto) + ($V_Adulto * 110);
                    break;
                case 'Vip':
                    $F_Voleto = ($Cuantos * 145) * 0.15;
                    $Subtotal = ($Cuantos * 145 - $F_Voleto) + ($V_Adulto * 145);
                    break;
            }
            break;
        default:
            switch ($Sala) {
                case 'Normal':
                    $Subtotal = $Voletos * 75;
                    break;
                case '3D':
                    $Subtotal = $Voletos * 110;
                    break;
                case 'Vip':
                    $Subtotal = $Voletos * 145;
                    break;
            }
            break;
    }

    
    $Iva = ($Subtotal * 16) / 116;
    $Total = $Subtotal;

    
    $Consulta = "UPDATE Cine 
                 SET Nombre='$Nombre', Sala='$Sala', Nom_Voletos='$Voletos', Ninos='$Niños', Cuantos='$Cuantos', total='$Total', Pelicula='$Pelicula' 
                 WHERE id='$id'";

    if ($conexion->query($Consulta) === TRUE) {
        header('Location: Buscar.php');
        exit();
    } else {
        echo "Error al actualizar: " . $conexion->error;
    }

    $conexion->close();
}
?>

</body>
</html>
