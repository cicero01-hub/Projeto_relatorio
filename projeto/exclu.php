<?php
    include "conexao.php";

    $id = $_GET['id'];

    if($conexao == true){
        $sql="DELETE FROM pessoas WHERE id = '$id'";
        $resultado = mysqli_query($conexao,$sql);
        if($resultado == true){
            header("Location:excluir.php?updated=true");
            exit;
        }else{
            echo "<script> alert ('Erro na hora de excluir');</script>";
        }
    }else{
        echo "<script> alert ('Erro de conexao');</script>";
    }
?>