<?php 
    $dns = "mysql:host=localhost;dbname=food";
    $user = "root";
    $password = "";

    try{
        $obj = new PDO($dns,$user,$password);
        //echo "CONNECTED";
    }catch(PDOException $e){
        echo $e->getMessage();
    }

?>