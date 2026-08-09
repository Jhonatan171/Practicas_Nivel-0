<?php
$palabra=strtolower(readline("Ingrese la palabra para poder invertirla: "));
$invertido="";
$derecha=strlen($palabra) - 1;
for($i=$derecha;$i>=0;$i--){
    $invertido=$invertido.$palabra[$i];
}
echo"La palabra al reves de $palabra es $invertido";
