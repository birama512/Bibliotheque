<?php
function connexion(){
    if ($_SERVER['SERVER_NAME'] == 'localhost'){
        $servername="localhost" ;
        $username="root" ;
        $dbname="ma_db" ;
        $password="" ;
    }
    else{
        $servername="sql101.iceiy.com";
        $username="icei_40616362";
        $dbname="icei_40616362_bibliotheque";
        $password="Risso2023";
    }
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