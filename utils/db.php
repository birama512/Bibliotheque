<?php
function connexion(){
    $servername="localhost" ;
    $username="root" ;
    $dbname="ma_db" ;
    $password="" ;
    $connexion=null;
    try{
        $dsn="mysql:host=$servername;dbname=$dbname" ;
        $connexion=new PDO($dsn,$username,$password);
        $connexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }catch(PDOException $e){
        echo "erreur". $e->getMessage();
    }
    return $connexion;
}

?>