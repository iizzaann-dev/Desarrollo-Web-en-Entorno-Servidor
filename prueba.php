
<?php

function distanciaHamming($stringA, $stringB, $caseSensitive = true)
{
    $contador = 0;

    if (strlen($stringA) != strlen($stringB)) {
        return -1;
    } else {
        if ($caseSensitive == false) {
            $stringA = strtolower($stringA);
            $stringB = strtolower($stringB);
        }

        for ($i = 0; $i < strlen($stringA); $i++) {
            if ($stringA[$i] != $stringB[$i]) {
                $contador++;
            }
        }

        return $contador;
    }
}

?>
