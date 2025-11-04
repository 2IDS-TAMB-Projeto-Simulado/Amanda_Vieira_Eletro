<?php
session_start();
if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">       
        <title>Página Inicial</title>
    </head>
    <body>
        <h1>Página Inicial</h1>
        <h2>Eletrodomesticos - Loja Digital</h2>
        <h3>Bem vindo, <?php echo $_SESSION['usuario']['NOME_USU']; ?>!</h3>
        <a href="listar_eletrodomesticos.php"><button>Cadastrar eletrodomesticos</button></a>
        <a href="gestao_estoque.php"><button>Gestão de estoque</button></a>
        <a href="login.php"><button>Logout</button></a>
    </body>
</html>