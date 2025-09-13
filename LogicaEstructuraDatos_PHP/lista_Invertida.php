<?php
// Función para invertir una lista de números
function listaInvertida($array){
    // Invierte el orden de los números dentro del array
    return array_reverse($array);
}

$numeros = [1,2,3,4,5,6,7];// Ingresar lista de números
echo "Lista: " . implode (", ", $numeros). "\n"; // Lista original
echo "Lista invertida: " . implode(", ", listaInvertida($numeros)); // Lista invertida
?>