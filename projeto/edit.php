<?php
    include "conexao.php";

    if(isset($_POST['sub'])){

        $id= $_POST['id'];
        $nome= $_POST['nome'];
        $funcao_pessoa= $_POST['funcao'];

        $sql="UPDATE pessoas SET nome_pessoa='$nome', funcao='$funcao_pessoa' WHERE id =$id";
        $result = mysqli_query($conexao, $sql);
    }
    header("Location: editar_2.php?id=$id&updated=true");
?>