<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
    <link rel="stylesheet" href="style.css">
<body>
    
    <div>
        
        <?php
    
    
    $conexion = new mysqli("localhost","root","","Pr2");
        
        $consultar = "SELECT id , Nombre , Sala , Nom_Voletos , Ninos , Cuantos , total , pelicula FROM Cine";

        $registros = $conexion->query($consultar);
    echo "<table>";
        echo"<tr>
                    <th>Id</th>
                    <th>Nombre</th>
                    <th>Sala</th>
                    <th>Nom_Voletos</th>
                    <th>Ninos</th>
                    <th>Cuantos</th>
                    <th>total</th>
                    <th>pelicula</th>
            </tr>";
        while ($reg=mysqli_fetch_array($registros)) {
            $id = $reg['id'];
            echo"<tr>";
            echo "<td>".$reg['id']."</td>";
            echo "<td>".$reg['Nombre']."</td>";
            echo "<td>".$reg['Sala']."</td>";
            echo "<td>".$reg['Nom_Voletos']."</td>";
            echo "<td>".$reg['Ninos']."</td>";
            echo "<td>".$reg['Cuantos']."</td>";
            echo "<td>".$reg['total']."</td>";
            echo "<td>".$reg['pelicula']."</td>";
            echo '<td> <a href="form_editar.php?id='.$id.'">Editar</a></td>';
            echo '<td> <a href="#" onclick="eliminar('.$id.')">Eliminar</a></td>';
            echo"</tr>";
                
        }
        echo "</table>";    

    ?>
    

    </div>
    
</body>

        <script type="text/javascript">
            function eliminar(id){
                if (confirm('¿Estás seguro de eliminar?')) {
                    location.href="Eliminar.php?id=" + id;
                }
            }
        </script>


</html>