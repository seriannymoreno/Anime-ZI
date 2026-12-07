<?php

include_once('../php/conex.php');

$Id=$_REQUEST['id'];
$sql="DELETE FROM usuario WHERE id='$Id'";
$query=mysqli_query($conn,$sql);

if($query){
    header('location:../listas/listaregistro.php');
}

?>