<?php
$palabra=strtolower(readline("Ingrese la palabra a verificar si es palindromo: "));
$izquierda=0;
$derecha=strlen($palabra) -1;
$espalindromo=true;
while($izquierda<$derecha){
    if($palabra[$izquierda]!==$palabra[$derecha]){
        $espalindromo=false;

    }
    $izquierda++;
    $derecha--;

}
if($espalindromo){
    echo"La palabra $palabra es palindromo";
}else{
    echo"La palabra $palabra no es palindromo";
}