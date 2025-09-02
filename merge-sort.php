<?php

function mergeSort($array) {
    // Caso base: si el array tiene 1 elemento o menos, ya está ordenado
    if (count($array) <= 1) {
        return $array;
    }
    
    // Dividir el array por la mitad
    $middle = floor(count($array) / 2);
    $left = array_slice($array, 0, $middle);
    $right = array_slice($array, $middle);
    
    // Recursivamente ordenar ambas mitades
    $left = mergeSort($left);
    $right = mergeSort($right);
    
    // Combinar las mitades ordenadas
    return merge($left, $right);
}

function merge($left, $right) {
    $result = [];
    $leftIndex = 0;
    $rightIndex = 0;
    
    // Comparar elementos y combinar en orden
    while ($leftIndex < count($left) && $rightIndex < count($right)) {
        if (strcasecmp($left[$leftIndex], $right[$rightIndex]) <= 0) {
            $result[] = $left[$leftIndex];
            $leftIndex++;
        } else {
            $result[] = $right[$rightIndex];
            $rightIndex++;
        }
    }
    
    // Agregar elementos restantes
    while ($leftIndex < count($left)) {
        $result[] = $left[$leftIndex];
        $leftIndex++;
    }
    
    while ($rightIndex < count($right)) {
        $result[] = $right[$rightIndex];
        $rightIndex++;
    }
    
    return $result;
}

// Lista de palabras para ordenar
$palabras = ["zebra", "apple", "banana", "orange", "grape", "cherry", "mango", "kiwi"];

echo "<h2>Merge Sort Algorithm</h2>";
echo "Lista original:\n";
echo '<pre>';
print_r($palabras);
echo '</pre>';

// Aplicar Merge Sort
$palabrasOrdenadas = mergeSort($palabras);

echo "\nLista ordenada alfabéticamente:\n";
echo '<pre>';
print_r($palabrasOrdenadas);
echo '</pre>';

?>