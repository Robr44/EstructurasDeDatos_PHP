<?php
    // Funcion para sumar números pares de una lista de numeros enteros
    function sumaNumPares($array){
        $suma = 0;
        foreach ($array as $numero){ // Recorrer lista
            if ($numero % 2) == 0){ // Si el numero se puede dividir entre 2
                $suma += $numero; // Sumamos ese numero
            }
        }
        return $suma;
    }

    $numeros = [1,2,3,4,5,6,7,8,9,10]; // Lista de numeros enteros
    echo "Lista completa: " . implode(", ", $numeros)."\n", // Lista original
    echo "Suma de números pares: " . sumaNumPares($numeros); // Lista con la suma de los numeros pares
?>