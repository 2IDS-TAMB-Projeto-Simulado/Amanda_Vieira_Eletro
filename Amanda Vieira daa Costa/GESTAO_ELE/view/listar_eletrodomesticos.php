<?php
require_once "./../controller/controller_eletrodomesticos.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$eletrodomesticos = new eletrodomesticos();
if (isset($_POST['botao_pesquisar'])) {
    $resultados = $eletrodomesticos->filtrar_eletrodomesticos($_POST['pesquisar']);
} 
else {
    $resultados = $eletrodomesticos->listar_eletrodomesticos();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">       
    <title>Lista de eletrodomesticos</title>
    <style>
        table{
            border-collapse:collapse;
        }
        tr, td, th{
            padding: 12px;
        }
    </style>
</head>
<body>
    <h1>Lista de eletrodomesticos</h1>
    <form method="POST">
        <input type="search" id="pesquisar" name="pesquisar" placeholder="Pesquisar...">
        <input type="submit" id="botao_pesquisar" name="botao_pesquisar" value="Filtrar">
    </form>
    
    <br>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Fornecedor</th>
            <th>Categoria</th>
            <th>Potencia</th>
            <th>Consumo</th>
            <th>Garantia</th>
             <th>Prioridade</th>
            <th>Editar</th>
            <th>Excluir</th>
        </tr>
        <?php
        if(count($resultados) > 0){
            foreach($resultados as $r){
                echo "<tr>";  
                echo "<td>".$r["ID_ELE"]."</td>";
                echo "<td>".$r["NOME_ELE"]."</td>";
                echo "<td>".$r["FORNECEDOR_ELE"]."</td>";
                echo "<td>".$r["CATEGORIA_ELE"]."</td>";
                echo "<td>".$r["POTENCIA_ELE"]."</td>";
                echo "<td>".$r["CONSUMO_ELE"]."</td>";
                echo "<td>".$r["GARANTIA_ELE"]."</td>";
                echo "<td>".$r["PRIORIDADE_ELE"]."</td>";
                echo "<td><a href='editar_eletrodomesticos.php?acao=editar_eletrodomesticos&id=".$r["ID_ELE"]."'>Editar</a></td>";
                echo "<td><a href='./../controller/controller_eletrodomesticos.php?acao=excluir_eletrodomesticos&id=".$r["ID_ELE"]."'>Excluir</a></td>";
                echo "</tr>";                            
            }
        }
        else{
            echo "<tr>";  
            echo "<th colspan='9'>Nenhum eletrodomesticos cadastrado!</th>";
            echo "</tr>";       
        }
        ?>
    </table>
    <br>
    <a href="cadastro_eletrodomesticos.php"><button>Cadastrar eletrodoméstico!</button></a>
    <br><br>
    <a href="inicial.php"><button>Voltar</button></a>
</body>
</html>
