
<?php
require_once "../config/db.php";
require_once "model_estoque.php";
require_once "model_logs.php";

class eletrodomesticos {
    public function cadastrar_eletrodomesticos($nome, $fornecedor, $categoria, $potencia, $consumo, $garantia, $prioridade, $fk_ID_USU) {
        $conn = Database::getConnection();
        $insert = $conn->prepare("INSERT INTO eletrodomesticos (NOME_ELE, FORNECEDOR_ELE, CATEGORIA_ELE, POTENCIA_ELE, CONSUMO_ELE, GARANTIA_ELE, PRIORIDADE_ELE, FK_ID_USU) VALUES (?, ?, ?, ?, ?, ?,?,?)");
        $insert->bind_param("sssssssi", $nome, $fornecedor, $categoria, $potencia, $consumo, $garantia, $prioridade, $fk_ID_USU);
        $success = $insert->execute();

        if ($success) {
            $ID_ELE = $conn->insert_id;

            $estoque = new Estoque();
            $estoque->adicionar_estoque(0, $fk_ID_USU, $ID_ELE); 

            $logs = new Logs();
            $logs->cadastrar_logs("eletrodomesticos <br> ID: $ID_ELE <br> NOME: $nome <br> AÇÃO: Cadastrado! <br> ID USUÁRIO: $fk_ID_USU");
        }

        $insert->close();
        return $success;
    }

    public function listar_eletrodomesticos() {
        $conn = Database::getConnection();
        $sql = "SELECT      D.ID_ELE,
                            D.NOME_ELE,
                            D.FORNECEDOR_ELE,
                            D.CATEGORIA_ELE,
                            D.POTENCIA_ELE,
                            D.CONSUMO_ELE,
                            D.GARANTIA_ELE,
                            D.PRIORIDADE_ELE,
                            E.QUANTIDADE_ESTOQUE,
                            U.NOME_USU,
                            U.EMAIL_USU
                FROM        eletrodomesticos D
                JOIN        USUARIO U ON D.FK_ID_USU = U.ID_USU
                LEFT JOIN   ESTOQUE E ON D.ID_ELE = E.FK_ID_ELE
                ORDER BY    D.NOME_ELE";
        $result = $conn->query($sql);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function excluir_eletrodomesticos($ID_ELE, $fk_ID_USU) {
        $conn = Database::getConnection();
        $delete = $conn->prepare("DELETE FROM eletrodomesticos WHERE ID_ELE = ?");
        $delete->bind_param("i", $ID_ELE);

        $logs = new Logs();
        $logs->cadastrar_logs("eletrodomesticos <br> ID: $ID_ELE <br> AÇÃO: Excluído! <br> ID USUÁRIO: $fk_ID_USU");

        $success = $delete->execute();
        $delete->close();
        return $success;
    }

    public function buscar_eletrodomesticos_pelo_id($id) {
        $conn = Database::getConnection();
        $select = $conn->prepare("SELECT    D.ID_ELE,
                                            D.NOME_ELE,
                                            D.FORNECEDOR_ELE,
                                            D.CATEGORIA_ELE,
                                            D.POTENCIA_ELE,
                                            D.CONSUMO_ELE,
                                            D.GARANTIA_ELE,
                                            D.PRIORIDADE_ELE,
                                            E.QUANTIDADE_ESTOQUE,
                                            U.NOME_USU,
                                            U.EMAIL_USU
                                FROM        eletrodomesticos D
                                JOIN        USUARIO U ON D.FK_ID_USU = U.ID_USU
                                LEFT JOIN   ESTOQUE E ON D.ID_ELE = E.FK_ID_ELE
                                WHERE       D.ID_ELE = ?
                                ORDER BY    D.NOME_ELE");
        $select->bind_param("i", $id);
        $select->execute();
        $result = $select->get_result();
        $eletrodomesticos = $result->fetch_all(MYSQLI_ASSOC);
        $select->close();
        return $eletrodomesticos;
    }

    public function editar_eletrodomesticos($nome, $fornecedor, $categoria, $potencia, $consumo, $garantia, $prioridade, $ID_ELE, $fk_ID_USU) {
        $conn = Database::getConnection();
        $update = $conn->prepare("UPDATE eletrodomesticos SET NOME_ELE = ?, FORNECEDOR_ELE = ?, CATEGORIA_ELE = ?, POTENCIA_ELE = ?, CONSUMO_ELE = ?, GARANTIA_ELE =?, PRIORIDADE_ELE = ? WHERE ID_ELE = ?");
        $update->bind_param("sssssssi", $nome, $fornecedor, $categoria, $potencia, $consumo, $garantia, $prioridade, $ID_ELE);
        $success = $update->execute();

        if ($success) {
            $logs = new Logs();
            $logs->cadastrar_logs("eletrodomesticos <br> ID: $ID_ELE <br> NOME: $nome <br> AÇÃO: Editado! <br> ID USUÁRIO: $fk_ID_USU");
        }

        $update->close();
        return $success;
    }

    public function filtrar_eletrodomesticos($campo) {
        $conn = Database::getConnection();
        $select = $conn->prepare("SELECT    D.ID_ELE,
                                            D.NOME_ELE,
                                            D.FORNECEDOR_ELE,
                                            D.CATEGORIA_ELE,
                                            D.POTENCIA_ELE,
                                            D.CONSUMO_ELE,
                                            D.GARANTIA_ELE,
                                            D.PRIORIDADE_ELE,
                                            E.QUANTIDADE_ESTOQUE,
                                            U.NOME_USU,
                                            U.EMAIL_USU
                                FROM        eletrodomesticos D
                                JOIN        USUARIO U ON D.FK_ID_USU = U.ID_USU
                                LEFT JOIN   ESTOQUE E ON D.ID_ELE = E.FK_ID_ELE
                                WHERE       D.NOME_ELE LIKE ?
                                ORDER BY    D.NOME_ELE");
        $termo = "%" . $campo . "%";
        $select->bind_param("s", $termo);
        $select->execute();
        $result = $select->get_result();
        $eletrodomesticos = $result->fetch_all(MYSQLI_ASSOC);
        $select->close();
        return $eletrodomesticos;
    }
}
?>