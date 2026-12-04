<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ejercicio0 5</title>
    <link rel="stylesheet" href="estilos.css">
</head>

<body>
    <h1>Relacion_3</h1>
    <h2>Izan Rico Blanco</h2>
    <h2 class="titulo_ejercicios">Ejercicio 05</h2>
    <label for="tipoDocumento">Tipo de documento:</label>

    <select name="tipoDocumento" id="tipoDocumento">
        <option value="dni">DNI</option>
        <option value="nie">nie</option>
        <option value="tie">TIE</option>
    </select>

    <script>
        document.getElementById("tipoDocumento").addEventListener("change", function() {
            if (this.value == "tie") {
                document.getElementById("soporte").style.display = "block";
            } else {
                document.getElementById("soporte").style.display = "none";
            }
        });

        function validarEmail(email) {
            let expresion = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return expresion.test(email);
        }

        function validarDNI(dni) {
            let letras = "TRWAGMYFPDXBNJZSQVHLCKE";

            dni = dni.toUpperCase();

            if (!/^\d{8}[A-Z]$/.test(dni)) {
                return false;
            }

            return letras[parseInt(dni.substring(0, 8)) % 23] == dni.charAt(8);
        }

        function validarNIE(nie) {
            let letras = "TRWAGMYFPDXBNJZSQVHLCKE";

            nie = nie.toUpperCase();

            if (!/^[XYZ]\d{7}[A-Z]$/.test(nie)) {
                return false;
            }

            nie = nie.replace("X", "0").replace("Y", "1").replace("Z", "2");

            return letras[parseInt(nie.substring(0, 8)) % 23] == nie.charAt(8);
        }

        function validarSoporte(soporte) {
            return /^E\d{8}$/.test(soporte.toUpperCase());
        }
    </script>
</body>

</html>