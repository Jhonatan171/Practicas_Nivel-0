<?php
$nombre=readline("Ingrese el nombre del estudiante: ");
$numeros=(int)readline("ingrese cuantas notas tiene el estudiante: ");
$suma=0;
if ($numeros<=0){
    echo("Ingrese numeros validos!!! ");
}
else{
    for($i=1; $i<=$numeros; $i++){
        $nota=(int)readline("Ingrese la nota: ");
        $suma= $nota + $suma; 
}
$promedio=$suma/$numeros;
echo("El promedio final del estudiante $nombre es: " . $promedio);

}


