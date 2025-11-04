<?php
require_once "./../controller/controller_eletrodomesticos.php";

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Editar eletrodomesticos</title>
</head>
<body>
    <h1>Editar eletrodomesticos</h1>
    <form action="" method="POST">
        <input type="hidden" name="ID_ELE" value="<?php echo $eletrodomesticos_editar['ID_ELE']; ?>">

        <label>Nome:</label><br>
        <input type="text" name="nome" value="<?php echo ($eletrodomesticos_editar['NOME_ELE']); ?>" required><br><br>

        <label>Fornecedor:</label><br>
        <input type="text" name="fornecedor" value="<?php echo ($eletrodomesticos_editar['FORNECEDOR_ELE']); ?>" required><br><br>

        <label>Categoria:</label><br>
        <input type="text" name="categoria" value="<?php echo ($eletrodomesticos_editar['CATEGORIA_ELE']); ?>" required><br><br>

        <label>Potencia:</label><br>
        <input type="text" name="potencia" value="<?php echo ($eletrodomesticos_editar['POTENCIA_ELE']); ?>" required><br><br>

        <label>Consumo</label><br>
        <input type="text" name="consumo" value="<?php echo ($eletrodomesticos_editar['CONSUMO_ELE']); ?>" required><br><br>

        <label>Garantia:</label><br>
        <input type="text" name="garantia" value="<?php echo($eletrodomesticos_editar['GARANTIA_ELE']); ?>" required><br><br>

         <label>Prioridade:</label><br>
        <input type="text" name="prioridade" value="<?php echo($eletrodomesticos_editar['PRIORIDADE_ELE']); ?>" required><br><br>

        <input type="submit" name="editar_eletrodomesticos" value="Salvar Alterações">
    </form>
    <br>
    <a href="listar_eletrodomesticos.php"><button type="button">Voltar</button></a>
</body>
</html>
