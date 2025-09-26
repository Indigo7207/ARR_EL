<?php 
$colores = array("amarillo","rojo","verde","gris");
$eliminar_color = "verde";
$valor = array_search($eliminar_color,$colores);

if($valor!==False){
    
    unset($colores[$valor]);

}
print_r($colores);

?>

