<?php
    // Funcion para calcular la frecuencia de los caracteres en una cadena de tecto
    function frecuenciaCaracteres($texto){
        $frecuencia = []; // Array vacio

            //Recorrer cada caracter del textoo
            for($i = 0; $i < strlen($texto); $i++){
                $caracter = $texto[$i]; // Obtener caracter en la posicion $i

                    if(isset($frecuencia[$caracter])){ // Verificar si el caracter existe dentro del array
                        $frecuencia[$caracter]++;  // Si existe aumentados en 1
                        
                    }else{
                        $frecuencia[$caracter] = 1; //Si no existe agregamos y aumentamos en 1
                    }

            }

            return $frecuencia;

        }
        
        $texto = "parangaricutirimicuaro"; // Agregar el texto a calcular
        $frecuencia = frecuenciaCaracteres($texto); // LLamar la funcion para calcular

        echo "Texto : $texto \n"; // Texto original
        echo "Frecuencia de caracteres: \n"; 

        // Recorrer array para imprimir cada caracter y la frecuencia
        foreach($frecuencia as $caracter => $cantidad){
            echo "'$caracter' => $cantidad \n"; // Mostrar caracter y cuantas veces aparece en el texto
         }

?>