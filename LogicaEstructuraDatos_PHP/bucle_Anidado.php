<?php
    // Funcion para imprimir la priramide de asteriscos
    function imprimirPiramide($filas){
        for($i = 1; $i <= $filas; $i++){
            // Imprimir espacion en blanco para centrar
            for($j = 1; $j <= $filas - $i; $j++){
                echo " ";
            }

            // Imprimir asteriscos
            for($k = 1; $k <= (2 * $i - 1); $k++){
                echo "*";
            }
            
            echo "\n";
        }
    }

    $filas = 7;
    imprimirPiramide($filas);
?>