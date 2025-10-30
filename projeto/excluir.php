<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/28f6bd4fbb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="excluir.css">
    <title>Home</title>
</head>
<body class="back">
    <div class="menu_superior">
        <H2>Painel-Excluir</H2>    
    </div>
    <div class="Informacao">
        <form action="" method="POST">
            <hr>
            <table>
                <tr>
                    <th>Nome</th>
                    <th>Função</th>
                </tr>
                <?php
                    include "conexao.php";

                    $sql = "SELECT * FROM pessoas";
                    $resultado= mysqli_query($conexao, $sql);
                    if($conexao == true){
                        while($dados = mysqli_fetch_assoc($resultado)){
                            $id = $dados["id"];
                            echo"<tr>";
                            echo"<td>", $dados['nome_pessoa'], "</td>";
                            echo"<td>", $dados['funcao'], "</td>";
                            echo"<td>","<a class='ex' href='exclu.php?id=$id'>Excluir</a>","</td>";
                            echo"</tr>";
                        }
                    }else{
                        echo "<script> alert ('Erro na conexao');</script>";
                    }
                ?> 
            </table>  
        </form>
    </div>
    <div class="menu_inferior">
        <a href="/projeto/home/home.php">Voltar</a>
    </div>
</body>
</html>