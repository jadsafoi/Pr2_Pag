<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Cine</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div>
<?php
$conexion = new mysqli('localhost','root','','Pr2');

$Nombre = $_POST['Nombre'];
$Pelicula = $_POST['Pelicula'];
$Sala = $_POST['Sala'];
$Voletos = $_POST['Voletos']; 
$Niños = $_POST['Niños']; 
$Cuantos = $_POST['Cuantos']; 

$F_Voleto = 0;
$Presio = 0;

if ($Niños == "Si") {
    $V_Adulto = $Voletos - $Cuantos;
} else {
    $V_Adulto = $Voletos;
}

switch ($Niños) {
    case 'Si':
        switch ($Sala) {
            case 'Normal':
                $F_Voleto = ($Cuantos * 75) * 0.15;
                $Presio = ($Cuantos * 75 - $F_Voleto) + ($V_Adulto * 75);
                break;
            case '3D':
                $F_Voleto = ($Cuantos * 110) * 0.15;
                $Presio = ($Cuantos * 110 - $F_Voleto) + ($V_Adulto * 110);
                break;
            case 'Vip':
                $F_Voleto = ($Cuantos * 145) * 0.15;
                $Presio = ($Cuantos * 145 - $F_Voleto) + ($V_Adulto * 145);
                break;
        }
        break;
    default:
        switch ($Sala) {
            case 'Normal':
                $Presio = $Voletos * 75;
                break;
            case '3D':
                $Presio = $Voletos * 110;
                break;
            case 'Vip':
                $Presio = $Voletos * 145;
                break;
        }
        break;
}

$Iva = ($Presio * 16) / 116;
$Sub = $Presio - $Iva;

echo '<h2>Ticket</h2>';
echo '<img src="Img/Logo.jpg" alt=""><br><br>';
echo '<table border="0" cellpadding="0" cellspacing="0">';
echo '<tr><td>Nombre :</td><td>' . $Nombre . '</td></tr>';
echo '<tr><td>Pelicula :</td><td>' . $Pelicula . '</td></tr>';
echo '<tr><td>Sala :</td><td>' . $Sala . '</td></tr>';
echo '<tr><td>Numero de Boletos :</td><td>' . $Voletos . '</td></tr>';
echo '<tr><td>Boletos de Adulto :</td><td>' . $V_Adulto . '</td></tr>';
echo '<tr><td>Boletos de Niños :</td><td>' . $Cuantos . '</td></tr>';
echo '<tr><td>Subtotal :</td><td>' . number_format($Sub, 2) . '</td></tr>';
echo '<tr><td>IVA :</td><td>' . number_format($Iva, 2) . '</td></tr>';
echo '<tr><td>Total :</td><td>' . number_format($Presio, 2) . '</td></tr>';
echo '</table>';

$consulta = "INSERT INTO Cine (Nombre, Sala, Nom_Voletos, Ninos, Cuantos, total, Pelicula) 
             VALUES ('$Nombre', '$Sala', '$Voletos', '$Niños', '$Cuantos', '$Presio', '$Pelicula')";
$conexion->query($consulta);
?>
<br>
</div>
</body>
</html>
