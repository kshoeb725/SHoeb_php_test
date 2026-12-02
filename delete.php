<?php
include "db.php";
if(isset($_GET["id"])){
    $id = $_GET["id"];

    $sql = $Conn->prepare("delete from menu where id =?");
    $sql->bind_param("i",$id);
    if($sql->execute()){
        header("location:dashboard.php");
    }
    
}

?>