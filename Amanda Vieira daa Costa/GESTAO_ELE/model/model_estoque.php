<?php
    require_once "../config/db.php";
    require_once "model_logs.php";

    class Estoque{
        public function adicionar_estoque($quantidade, $fk_ID_USU, $fk_ID_ELE) {
            $conn = Database::getConnection();
            $insert = $conn->prepare("INSERT INTO ESTOQUE (QUANTIDADE_ESTOQUE, FK_ID_ELE) VALUES (?, ?)");
            $insert->bind_param("ii", $quantidade, $fk_ID_ELE);
            $success = $insert->execute(); 
            $insert->close();
            return $success;
        }
        public function atualizar_estoque($quantidade, $fk_ID_ELE, $fk_ID_USU) {
            $conn = Database::getConnection();
            $update = $conn->prepare("UPDATE ESTOQUE SET  QUANTIDADE_ESTOQUE = ? WHERE FK_ID_ELE = ?");
            $update->bind_param("ii", $quantidade, $fk_ID_ELE);
            $success = $update->execute();

            if($success){
                $logs = new Logs();
                $logs->cadastrar_logs("eletrodomesticos <br> ID: ".$fk_ID_ELE." <br> AÇÃO: Estoque editado <br> NOVA QTD: ".$quantidade_estoque."<br> ID USUÁRIO: ".$fk_ID_USU);
            }
            $update->close();
            return $success;
        }
    }
?>