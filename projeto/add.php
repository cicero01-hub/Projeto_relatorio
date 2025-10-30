<!DOCTYPE html>
<?php
    include "conexao.php";
    if($_POST == true){ // se foi enviado dados pelo formulario via POST faça...
        if($conexao == true){ // se a conexao foi realizxada com sucesso faça...
            $nome = $_POST['nome']; // armazena na variavel o valor que veio do POST com o name="nome"
            $funcao = $_POST['funcao'];// armazena na variavel o valor que veio do POST com o name="funcao"

            $sql = "INSERT INTO pessoas (nome_pessoa, funcao) VALUES ('$nome','$funcao')";// consulta que será feita no banco de dados, nessa caso o cadastro da passoa e sua função!

            $res = mysqli_query($conexao, $sql); 

            if($res==true){
                echo "<script> alert ('cadastro realizado com sucesso');</script>";
            }else{
                echo "<script> alert ('cadastro realizado com erro');</script>";
            }
        } else{
            echo "Erro de conexão";
        }
    }else{
        echo "Botão de salvar não clicado";
    }
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="add.css">
    <title>ADD</title>
</head>
<body>
    <div class="menu_superior">
        <H2>Painel-Add</H2>    
    </div>
    <div class="Informacao">
        <div class="form-add">
            <form action="add.php" method="POST">
                <input type="text" name="nome"  placeholder="Nome">
                <input type="text" name="funcao"  placeholder="Função">
                <input type="submit" name="submit" value="Cadastrar"> 
            </form>
        </div>
    </div>
    <div class="menu_inferior">
        <a href="/projeto/home/home.php">Voltar</a>
    </div>
</body>
</html>