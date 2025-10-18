<?php
$conexion = new mysqli("localhost", "root", "", "Pr2");
$id = $_GET['id'];

$consultar = "SELECT id, Nombre, Sala, Nom_Voletos, Ninos, Cuantos, total, pelicula FROM Cine WHERE id = '$id'";
$registros = $conexion->query($consultar);
$reg = mysqli_fetch_array($registros);

$Nombre = $reg['Nombre'];
$Sala = $reg['Sala'];
$Nom_Voletos = $reg['Nom_Voletos'];
$Ninos = $reg['Ninos'];
$Cuantos = $reg['Cuantos'];
$Total = $reg['total'];
$Peli = $reg['pelicula'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Editar registro</title>
</head>
    <link rel="stylesheet" href="style.css">
<body>
    <div>


    <style>
  .oculto {
    display: none;
  }
  #alerta {
    color: red;
    font-weight: bold;
    display: none;
  }
</style>

<form action="Editar.php" onsubmit="return verificar()" method="post">
  <div id="alerta"></div>

  <input type="hidden" name="id" value="<?php echo $id; ?>">

  <h2>Nombre</h2>
  <input type="text" name="Nombre" value="<?php echo $Nombre; ?>">

  <h2>Pelicula</h2>
  <select name="Pelicula">
    <option value="Padrino" <?php if ($Peli == "Padrino") echo 'selected'; ?>>Padrino</option>
    <option value="Buenos Muchachos" <?php if ($Peli == "Buenos Muchachos") echo 'selected'; ?>>Buenos Muchachos</option>
    <option value="La lista de Schindler" <?php if ($Peli == "La lista de Schindler") echo 'selected'; ?>>La lista de Schindler</option>
    <option value="Forrest Gump" <?php if ($Peli == "Forrest Gump") echo 'selected'; ?>>Forrest Gump</option>
    <option value="La vida es bella" <?php if ($Peli == "La vida es bella") echo 'selected'; ?>>La vida es bella</option>
    <option value="Interstellar" <?php if ($Peli == "Interstellar") echo 'selected'; ?>>Interstellar</option>
    <option value="The Pianist" <?php if ($Peli == "The Pianist") echo 'selected'; ?>>La vida es bella</option>
    <option value="Sueño de libertad" <?php if ($Peli == "Sueño de libertad") echo 'selected'; ?>>Sueño de libertad</option>
    <option value="lobo de wall street" <?php if ($Peli == "lobo de wall street") echo 'selected'; ?>>lobo de wall street</option>
    <option value="Hermanos de Sangre" <?php if ($Peli == "Hermanos de Sangre") echo 'selected'; ?>>Hermanos de Sangre</option>
  </select>

  <h2>Sala</h2>
  <select name="Sala">
    <option value="Normal" <?php if ($Sala == "Normal") echo 'selected'; ?>>Normal</option>
    <option value="3D" <?php if ($Sala == "3D") echo 'selected'; ?>>3D</option>
    <option value="Vip" <?php if ($Sala == "Vip") echo 'selected'; ?>>Vip</option>
  </select>

  <h2>No. Boletos</h2>
  <input type="number" name="Voletos" id="numero" value="<?php echo $Nom_Voletos; ?>">

  <h2 id="Desicion" class="oculto">¿Llevan niños?</h2>
  <select name="Ninos" id="Desicion1" class="oculto">
    <option value="No" <?php if ($Ninos == "No") echo 'selected'; ?>>No</option>
    <option value="Si" <?php if ($Ninos == "Si") echo 'selected'; ?>>Si</option>
  </select>

  <h2 id="Desicion2" class="oculto">¿Cuántos niños?</h2>
  <input type="number" name="Cuantos" id="Desicion3" class="oculto" value="<?php echo $Cuantos; ?>">

  <br><br>
  <input type="submit" value="Enviar">
  <input type="reset" value="Reset">
</form>

<script src="script.js">

  const numero = document.getElementById('numero');
const campos = document.getElementById('Desicion');
const campos1 = document.getElementById('Desicion1');
const campos2n = document.getElementById('Desicion2');
const campos3n = document.getElementById('Desicion3');
const alerta = document.getElementById('alerta');

numero.addEventListener('input', function () {
  const valor = parseInt(this.value);

  switch (true) {
    case (valor >= 2):
      campos.classList.remove('oculto');
      campos1.classList.remove('oculto');
      break;

    default:
      campos.classList.add('oculto');
      campos1.classList.add('oculto');
      campos2n.classList.add('oculto');
      campos3n.classList.add('oculto');
      break;
  }
});

campos1.addEventListener('change', function () {
  switch (this.value) {
    case 'Si':
      campos2n.classList.remove('oculto');
      campos3n.classList.remove('oculto');
      break;

    default:
      campos2n.classList.add('oculto');
      campos3n.classList.add('oculto');
      break;
  }
});

</script>
</div>
</body>
</html>
