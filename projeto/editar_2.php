<!DOCTYPE html>
<?php
    $nome = "";
    $funcao = "";
    if(!empty($_GET['id'])){
        $id = $_GET['id'];
        include "conexao.php";

        if($conexao == true){
            $sql = "SELECT * FROM pessoas WHERE id = $id";
            $resultado = mysqli_query($conexao, $sql);

            if($resultado -> num_rows > 0){
                while($dados = mysqli_fetch_assoc($resultado)){
                    $nome = $dados['nome_pessoa'];
                    $funcao = $dados['funcao'];
                }
            }else{
                echo "erro";
            }
        }else{
            echo "erro de conexao";
        }
    }
?>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="editar_2.css">
    <title>Document</title>
</head>
<body>
    <div class="menu_superior">
        <H2>Painel-Editar</H2>    
    </div>
    <div class="Informacao">
        <div class="form-add">
            <form action="edit.php" method="POST">
                <input type="text" name="nome"  value="<?php echo $nome ?>">
                <input type="text" name="funcao"  value="<?php echo $funcao ?>">
                <input type="hidden" name="id" value="<?php echo $id ?>">
                <input type="submit" name="sub" value="Salvar"> 
            </form>
        </div>
    </div>
    <div class="menu_inferior">
        <a href="/projeto/editar/editar.php">Voltar</a>
    </div>
</body>
</html>