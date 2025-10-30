<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://kit.fontawesome.com/28f6bd4fbb.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="home.css">
    <title>Home</title>
</head>
<body class="back">
    <div class="menu_superior">
        <button class="botao"><i class="fa-regular fa-house"></i></button>
        <H2>Painel</H2>
        <i class="fa-regular fa-circle-user"></i>
    </div>
    <nav class="nav">
        <ul>
            <li><a href="add.php">Adicionar pessoa</a></li><br>
            <li><a href="excluir.php">Excluir pessoa</a></li><br>
            <li><a href="editar.php">Editar pessoa</a></li><br>
        </ul>
        <a href="#">
            <div class="logont">
                <a>sair</a>
                <i class="fa-solid fa-right-to-bracket"></i>
            </div>
        </a>    
    </nav>
    <div class="Informacao">
        <form action="home.php" method="POST">
            <input type="date"><br>
            <hr>
            <table>
                <tr>
                    <th>Nome</th>
                    <th>Função</th>
                    <th>Presença</th>
                </tr>
                <?php
                    include "conexao.php";

                    $sql = "SELECT * FROM pessoas";
                    $resultado= mysqli_query($conexao, $sql);
                    if($conexao == true){
                        while($dados = mysqli_fetch_assoc($resultado)){
                            echo"<tr>";
                            echo"<td>", $dados['nome_pessoa'], "</td>";
                            echo"<td>", $dados['funcao'], "</td>";
                            echo"<td><input type='checkbox'></td>";
                            echo"</tr>";
                        }
                    }else{
                        echo "<script> alert ('Erro na conexao');</script>";
                    }
                ?>
            </table>
            <input type="submit">   
        </form>
    </div>
    <div class="menu_inferior">
        <a href="adicionar/add.php">Adicionar pessoa</a>
        <a href="excluir.php">Excluir pessoa</a>
        <a href="editar.php">Editar pessoa</a>
    </div>
</body>
<script src="home.js"></script>
</html>