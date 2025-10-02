<?php 
 
$arr=array(1,2,3,4);

function create(&$array,$num){
    $array[]=$num;
    foreach($array as $value){
        echo $value ." ";
    }
}

//create($arr,8);
 
function read(&$array,$num){
    echo $array[$num];
}
//read($arr,2);


function update(&$array,$index,$value){
    $array[$index]=$value;
    echo $array[$index];
}
update($arr,2,5);



function delete(&$array,$index){
    unset($array[$index]);
    foreach($array as $value){
        echo $value ." ";
    }
}

//delete($arr,3);
?>