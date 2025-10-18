 const numero = document.getElementById('numero');
    const campos = document.getElementById('Desicion');
    const campos1 = document.getElementById('Desicion1');
    const campos2n = document.getElementById('Desicion2');
    const campos3n = document.getElementById('Desicion3');
    const alerta = document.getElementById('alerta');

    numero.addEventListener('input', function () {
      if (parseInt(this.value) >= 2) {
        campos.classList.remove('oculto');
        campos1.classList.remove('oculto');
      } else {
        campos.classList.add('oculto');
        campos1.classList.add('oculto');
        campos2n.classList.add('oculto');
        campos3n.classList.add('oculto');
      }
    });

    campos1.addEventListener('change', function () {
      if (this.value === 'Si') {
        campos2n.classList.remove('oculto');
        campos3n.classList.remove('oculto');
      } else {
        campos2n.classList.add('oculto');
        campos3n.classList.add('oculto');
      }
    });

    function verificar() {
      const totalBoletos = Number(numero.value);
      const boletosNinos = Number(campos3n.value);

      if (boletosNinos >= totalBoletos && !isNaN(boletosNinos)) {
        alerta.innerText = "Los boletos de los niños no pueden ser mayores o iguales al numero de boletos.";
        alerta.style.display = "block";
        return false; 
      } else {
        alerta.style.display = "none";
        return true;
      }
    }