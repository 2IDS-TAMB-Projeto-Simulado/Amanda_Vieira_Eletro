<?php
require_once "./../controller/controller_eletrodomesticos.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}

$eletrodomesticos = new eletrodomesticos();
if (isset($_POST['botao_pesquisar'])) {
    $resultados = $eletrodomesticos->filtrar_eletrodomesticos($_POST['pesquisar']);
} else {
    $resultados = $eletrodomesticos->listar_eletrodomesticos();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">       
    <title>Gestão de eletrodomésticos</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            padding: 12px;
            border: 1px solid #000;
            text-align: center;
        }
        input[type=number] {
            width: 80px;
        }
        select {
            width: 140px;
        }
    </style>
</head>
<body>
    <h1>Gestão de eletrodomesticos</h1>

    <form method="POST">
        <input type="search" id="pesquisar" name="pesquisar" placeholder="Pesquisar por nome...">
        <input type="submit" id="botao_pesquisar" name="botao_pesquisar" value="Filtrar">
    </form>

    <br>
    <table>
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Fornecedor</th>
            <th>Categoria</th>
            <th>Potencia</th>
            <th>Consumo</th>
            <th>Garantia</th>
            <th>Prioridade</th>
            <th>Qtd Estoque</th>
            <th>Ação Estoque</th>
            <th>Qtd</th>
            <th>Atualizar</th>
        </tr>

        <?php if(count($resultados) > 0): ?>
            <?php foreach($resultados as $r): ?>
                <tr>
                    <form method="POST" action="./../controller/controller_estoque.php">
                    <td><?= $r["ID_ELE"] ?></td>
                    <td><?= $r["NOME_ELE"] ?></td>
                    <td><?= $r["FORNECEDOR_ELE"] ?></td>
                    <td><?= $r["CATEGORIA_ELE"] ?></td>
                    <td><?= $r["POTENCIA_ELE"] ?></td>
                    <td><?= $r["CONSUMO_ELE"] ?></td>
                    <td><?= $r["GARANTIA_ELE"] ?></td>
                    <td><?= $r["PRIORIDADE_ELE"] ?></td>
                    <td><input type='number' name='estoque_qtd' id='estoque_qtd' value="<?= $r["QUANTIDADE_ESTOQUE"]?>" readonly></td>
                    <td>
                            <input type="hidden" name="ID_ELE" value="<?= $r["ID_ELE"] ?>">
                            <select name="acao_estoque" required>
                                <option value="">Selecione...</option>
                                <option value="entrada">Entrada</option>
                                <option value="saida">Saída</option>
                            </select>
                    </td>
                    <td>
                        <input type="number" name="qtd_aumentar_diminuir" min="1" required>
                    </td>
                    <td>
                        <input type="submit" name="botao_atualizar" value="Atualizar">
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        <?php else: ?>
            <tr>
                <td colspan="13">Nenhum eletrodoméstico cadastrado!</td>
            </tr>
        <?php endif; ?>
    </table>

    <br>
    <a href="cadastro_eletrodomesticos.php"><button>Cadastrar eletrodomesticos</button></a>
    <br><br>
    <a href="inicial.php"><button>Voltar</button></a>
</body>
</html>
