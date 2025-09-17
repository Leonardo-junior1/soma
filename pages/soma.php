<?php 
$numeros = [1, 2, 3, 4, 5, 6, 7, 8, 9, 10];

echo "Numeros do arrey: ";
for ($posicao = 0; $posicao < 10; $posicao++) {
    echo $numeros [$posicao] . "";
} 

$soma = 0; 
for ($posicao = 0; $posicao < 10; $posicao++) {
    $soma = $soma + $numeros[$posicao];
}

echo " soma de todos os numeros: ";
echo $soma;

echo " array invertido: ";
for ($posicao = 9; $posicao >= 0; $posicao--) {
    echo $numeros[$posicao] . "";
}
?>