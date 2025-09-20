<?php

/**
 * 1 ~ Generar los primeros n terminos de la serie Fibonacci
 * @param int $n El numero de términos a generar
 * @return array Un array con la serie Fibonacci
 */

function generarFibonacci($n) {
    // Inicializamos un array para almacenar la serie
    $fibonacci = [];

    // Casos base, segun la definición de la serie
    // Si n es 0 o menos, devolvemos un array vacio
    if ($n <= 0) {
        return $fibonacci;
    }

    // El primer termino siempre es 0
    $fibonacci[] = 0;

    // Si n es 1, ya hemos terminado
    if ($n == 1) {
        return $fibonacci;
    }

    // El segundo termino siempre es 1
    $fibonacci[] = 1;

    // Usamos un bucle for para generar los terminos restantes
    // Empezamos en 2 porque ya tenemos los dos primeros terminos (indices 0 y 1)
    for ($i = 2; $i < $n; $i++) {
        // Cada nuevo término es la suma de los dos anteriores
        // $fibonacci[$i - 1] es el termino anterior
        // $fibonacci[$i - 2] es el termino ante-anterior
        $fibonacci[] = $fibonacci[$i - 1] + $fibonacci[$i - 2];
    }

    return $fibonacci;
}

// --- Pruebas para Fibonacci ---
echo "<h2>Serie Fibonacci</h2>";
$terminos = 10;
$resultadoFibonacci = generarFibonacci($terminos);
echo "Los primeros " . $terminos . " terminos de la serie Fibonacci son: ";
// Usamos implode para convertir el array en una cadena de texto legible
echo implode(", ", $resultadoFibonacci); // Salida esperada: 0, 1, 1, 2, 3, 5, 8, 13, 21, 34



/**
 * 2 ~ Determinar si un numero dado es primo
 * @param int $numero El número a verificar
 * @return bool Devuelve true si el número es primo, false en caso contrario
 */
function esPrimo($numero) {
    // Los números menores o iguales a 1 no son primos por definición
    if ($numero <= 1) {
        return false;
    }

    // El 2 es el unico número primo par
    if ($numero == 2) {
        return true;
    }
    
    // Si es par y mayor que 2, no es primo
    // Esto es una optimización para descartar todos los otros pares
    if ($numero % 2 == 0) {
        return false;
    }

    // Usamos un bucle for para buscar divisores
    // Empezamos en 3 y solo comprobamos los números impares hasta la raíz cuadrada del número
    // No tiene sentido comprobar más allá de la raíz cuadrada
    for ($i = 3; $i <= sqrt($numero); $i += 2) {
        // Si encontramos un divisor, el número no es primo
        if ($numero % $i == 0) {
            return false;
        }
    }

    // Si el bucle termina sin encontrar divisores, el número es primo
    return true;
}

// --- Pruebas para Números Primos ---
echo "<h2>Números Primos</h2>";
$numeroPrueba1 = 7;
$numeroPrueba2 = 10;

if (esPrimo($numeroPrueba1)) {
    echo "El número " . $numeroPrueba1 . " es primo. <br>"; // Salida esperada
} else {
    echo "El número " . $numeroPrueba1 . " no es primo. <br>";
}

if (esPrimo($numeroPrueba2)) {
    echo "El número " . $numeroPrueba2 . " es primo. <br>";
} else {
    echo "El número " . $numeroPrueba2 . " no es primo. <br>"; // Salida esperada
}



/**
 * 3 ~ Determinar si una cadena de texto es un palindromo
 * @param string $cadena La cadena de texto a verificar
 * @return bool Devuelve true si es un palindromo, false en caso contrario.
 */
function esPalindromo($cadena) {
    // 1 Convertir la cadena a minusculas para ignorar mayusculas/minusculas
    $cadena = strtolower($cadena);

    // 2 Eliminar caracteres que no sean letras o numeros
    // Usamos una expresión regular para quedarnos solo con caracteres alfanumericos
    $cadenaLimpia = preg_replace("/[^a-z0-9]/", '', $cadena);

    // 3 Invertir la cadena limpia, PHP tiene una función nativa para esto
    $cadenaInvertida = strrev($cadenaLimpia);
    
    // 4 Comparar la cadena limpia con su versión invertida
    // Si son idénticas, es un palíndromo
    return $cadenaLimpia == $cadenaInvertida;
}

// --- Pruebas para Palindromos ---
echo "<h2>Palíndromos</h2>";
$palabra1 = "Radar";
$palabra2 = "Anita lava la tina";
$palabra3 = "Hola Mundo";

if (esPalindromo($palabra1)) {
    echo "'" . $palabra1 . "' es un palíndromo. <br>"; // Salida esperada
} else {
    echo "'" . $palabra1 . "' no es un palíndromo. <br>";
}

if (esPalindromo($palabra2)) {
    echo "'" . $palabra2 . "' es un palíndromo. <br>"; // Salida esperada
} else {
    echo "'" . $palabra2 . "' no es un palíndromo. <br>";
}

if (esPalindromo($palabra3)) {
    echo "'" . $palabra3 . "' es un palíndromo. <br>";
} else {
    echo "'" . $palabra3 . "' no es un palíndromo. <br>"; // Salida esperada
}

?>