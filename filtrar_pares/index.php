<?php
 echo "Ingrese la cantidad de numeros: ";
$num = (int) trim(fgets(STDIN));
$elementos = [];

for ($i = 0; $i < $num; $i++) {
    echo "Ingrese un elemento " . ($i + 1) . ": ";
    $elementos[] = (int) trim(fgets(STDIN));
}

echo "\nArray Original: [" . implode(",", $elementos) . "]\n";

$pares = array_filter($elementos, fn($numero) => $numero % 2 === 0);

echo "Array filtrada: [" . implode(",", $pares) . "]\n";
?>

