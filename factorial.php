<?php
$numero=(int)readline("Ingrese el numero que quiere averiguar su factorial: ");
$factorial=1;
for($i=1; $i<=$numero; $i++){
    $factorial = $factorial * $i;
}
echo"el factorial de $numero es:  $factorial\n";