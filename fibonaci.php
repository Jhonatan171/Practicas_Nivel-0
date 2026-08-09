<?php
$criterio=(int)readline("Cuantas veces quieres utilizar el criterio de fibonaci: ");
for($i=1;$i<=$criterio; $i++){
    if($i==1){
        $anterior=0;
        echo"$anterior ";
    }elseif($i==2){
        $actual=1;
        echo"$actual ";
    }else {

        $siguiente=$anterior+$actual;
        echo"$siguiente ";
        $anterior=$actual;
        $actual=$siguiente;
    }

}
