<?php 

    function sumaPares($n){

        $resultado = 0;

        for ($i = 0; $i <= $n; $i++){ #Se inclue el número n en caso de que este también sea par
            $resultado += $i * 2;
        }
        return $resultado;
    }

    function potenciaRecursiva($base, $exponente){

        if($exponente != 0){
            return $base * potenciaRecursiva($base, $exponente - 1);
        }else{
            return 1;
        }
    }

    function esPrimo($n){

        if ($n < 2){
            return false;
        }

        for($i = 2; $i < $n; $i++){
            if($n % $i == 0){
                return false;
            }
        }
        return true;
    }
        

    if ($_SERVER['REQUEST_METHOD'] === 'POST'){
        if(isset($_POST["codigo_operacion"])){
            $codigo = trim($_POST["codigo_operacion"]);
        }

        if(isset($_POST["numero1"])){
            $numero1 = $_POST["numero1"];
        }

        if(isset($_POST["numero2"])){
            $numero2 = $_POST["numero2"];
        }

        if(isset($_POST["desplegable"])){
            $desplegable = $_POST["desplegable"];
        }

        if($codigo != preg_match('/^[A-Z]{2}-[0-9]{4}$/', $codigo)){
            echo htmlspecialchars("El código introducido no coincide con el formato correspondiente", ENT_QUOTES, "UTF-8");

        }

        $numeroBien1 = filter_var($numero1, FILTER_VALIDATE_INT);
        $numeroBien2 = filter_var($numero2, FILTER_VALIDATE_INT);

        if($numeroBien1 < 1 or $numeroBien1 >20 or $numeroBien1 == false){
            echo "El número introducido es menor de 1, mayor de 20 o no es primo.";
        }

        if(!in_array($desplegable, [1, 2, 3], true)){
            echo "No se ha seleccionado una opción válida";
        }

        $resultado = match($desplegable){
            "1" => sumaPares($numeroBien1),
            "2" => potenciaRecursiva($numeroBien1, $numeroBien2),
            "3" => esPrimo($numeroValidado)
                ? "Es un número primo"
                : "No es un número primo"
        };

        $codigoCorrecto = htmlspecialchars($codigo);
        

        echo "<p>El código introducido es: </p><br>";
        echo $codigoCorrecto;
        echo "<br> <br>";

        echo "<p>El primer número introducido es: </p> <br> ";
        echo $numeroBien1;

        echo "<p>El segundo número introducido es: </p> <br> ";
        echo $numeroBien2;
        echo "<br> <br>";

        
        echo "<p>El resultado es: </p> <br>";
        echo $resultado . "<br>";

        
    }else{
        echo "<p>Alguno de los datos es incorrecto o no se han ingresado. Intentelo de nuevo</p>";
    }

; ?>