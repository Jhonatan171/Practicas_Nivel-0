<?php
$numero=(int)readline("Que numero de la tabla desea multiplicar: ");
$limite=(int)readline("Hasta que numero deseas multiplicar: ");
for($i=1; $i<=$limite; $i++){
    $resultado =$numero * $i;
    echo"$numero * $i =  $resultado \n";
}

