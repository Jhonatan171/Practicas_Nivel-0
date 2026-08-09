<?php
$cantidadNumeros=(int)readline("Ingrese la cantidad de numeros que quiere sumar: ");
$numeros=0;
for($i=1;$i<=$cantidadNumeros;$i++){
    $num=(int)readline("Ingrese el numero: ");
    $numeros=$numeros + $num;
}
echo"El resultado final es: " . $numeros;
   
