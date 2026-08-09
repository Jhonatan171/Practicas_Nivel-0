<?php
$palabra=strtolower( readline("Ingrese una o mas palabras: "));
$cantidad= strlen($palabra);
$contador=0;
for($i=0;$i<$cantidad; $i++){
    if($palabra[$i]=="a"||$palabra[$i]=="e"||$palabra[$i]=="i"||$palabra[$i]=="o"||$palabra[$i]=="u"){
        $contador++; 
    }
}
  echo"La palabra $palabra tiene $contador vocales";
