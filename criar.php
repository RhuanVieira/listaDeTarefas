<?php

require "index.php";

if($_SERVER['REQUEST_METHOD'] == "POST"){

$rm = $_POST["rm"];
$senha = $_POST["senha"];


$sql = "INSERT INTO usuarios (rm, senha) VALUES  (?, ?)";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ss", $rm, $senha);

if(mysqli_stmt_execute($stmt)){
    echo "Usuario cadastrado com sucesso";
}else{
    echo "erro ao cadastrar: " . mysqli_error($conn);
}

mysqli_stmt_close($stmt);
mysqli_close($conn);

}