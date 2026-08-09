<?php
echo"Los numeros que hay en la terminal:[2, 4, 5, 6, 10, 23]\n ";
$numeros=[2, 4, 5, 6, 10, 23];
$num=readline("Ingrese el numero: ");
$contador=count($numeros);
$encontrado=false;
for($i=0;$i<$contador;$i++){
    if($numeros[$i]==$num){
        $encontrado=true;
        $posicion=$i;
    }
}
if($encontrado){
    echo"el numero fue encontrado y en la posicion: " . ($posicion+1);
}else{
    echo"el numero no fue encontrado";
}