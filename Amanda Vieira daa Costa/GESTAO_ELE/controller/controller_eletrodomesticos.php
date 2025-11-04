<?php
require_once "../model/model_eletrodomesticos.php";
session_start();

$eletrodomesticos = new eletrodomesticos();

// CADASTRAR eletrodomesticos
if(isset($_POST["cadastrar_eletrodomesticos"])){
    $resultado = $eletrodomesticos->cadastrar_eletrodomesticos(
        $_POST["nome"], 
        $_POST["fornecedor"], 
        $_POST["categoria"], 
        $_POST["potencia"], 
        $_POST["consumo"], 
        $_POST["garantia"], 
        $_POST["prioridade"], 
        $_SESSION['usuario']['ID_USU']
    );

    if($resultado){
        echo "<script>
                alert('eletrodomesticos cadastrado com sucesso!');
                window.location.href='../view/listar_eletrodomesticos.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro ao cadastrar eletrodomesticos!');
                window.location.href='../view/listar_eletrodomesticos.php';
              </script>";
    }
    exit();
}

if(isset($_GET["acao"]) && $_GET["acao"] == "editar_eletrodomesticos"){
    $resultados = $eletrodomesticos->buscar_eletrodomesticos_pelo_id($_GET["id"]);
    
    if(!empty($resultados)) {
        $eletrodomesticos_editar = $resultados[0];
    } else {
        echo "<script>
                alert('eletrodomesticos não encontrado!');
                window.location.href='../view/listar_eletrodomesticos.php';
              </script>";
        exit();
    }
}

if(isset($_POST["editar_eletrodomesticos"])){

    $resultado = $eletrodomesticos->editar_eletrodomesticos(
        $_POST["nome"], 
        $_POST["fornecedor"], 
        $_POST["categoria"], 
        $_POST["potencia"], 
        $_POST["consumo"], 
        $_POST["garantia"],
        $_POST["prioridade"], 
        $_GET["id"],
        $_SESSION['usuario']["ID_USU"]        
    );

    if($resultado){
        echo "<script>
                alert('eletrodomesticos atualizado com sucesso!');
                window.location.href='../view/listar_eletrodomesticos.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro ao atualizar eletrodomesticos!');
                window.location.href='../view/listar_eletrodomesticos.php';
              </script>";
    }
    exit();
}

// EXCLUIR eletrodomesticos
if(isset($_GET["acao"]) && $_GET["acao"] == "excluir_eletrodomesticos" && isset($_GET["id"])){
    $resultado = $eletrodomesticos->excluir_eletrodomesticos($_GET["id"], $_SESSION['usuario']['ID_USU']);
    if($resultado){
        echo "<script>
                alert('eletrodomesticos excluído com sucesso!');
                window.location.href='../view/listar_eletrodomesticos.php';
              </script>";
    } else {
        echo "<script>
                alert('Erro ao excluir eletrodomesticos!');
                window.location.href='../view/listar_eletrodomesticos.php';
              </script>";
    }
    exit();
}
?>
