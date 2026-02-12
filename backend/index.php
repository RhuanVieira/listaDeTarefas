<?php
    $host = "localhost";
    $dbname = "crud";
    $user = "root";
    $pass = "";


    try {
     $conn = new mysqli($host, $user, $pass, $dbname);
        echo "conexão feita com sucesso!";
        header("location: ../cadastro.php");
    }catch (mysqli_sql_exception $e){
         echo "erro de conexão com o mysql";
    }
       
    
    

    

?>