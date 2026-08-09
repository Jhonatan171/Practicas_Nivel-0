<?php
$nombre=readline ("Ingrese su nombre: ");
$cantidadNumeros=(int)readline("Cuantos numeros quieres ingresar: ");
$primerNumero=(int)readline("Ingrese el primer numero: "); 
$numeroMayor=$primerNumero;
for($i=1;$i<$cantidadNumeros;$i++){
    $nuevoNumero=(int)readline("Ingrese el nuevo numero: ");
    if($nuevoNumero> $numeroMayor){
        $numeroMayor=$nuevoNumero;

    }
}
echo"El numero mayor es: ". $numeroMayor;


?>