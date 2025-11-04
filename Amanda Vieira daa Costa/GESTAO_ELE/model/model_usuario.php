<?php
    require_once "../config/db.php";

    class Usuario{
        public function buscar_usuario($email, $senha) {
            $conn = Database::getConnection();
            $select = $conn->prepare("SELECT * FROM USUARIO WHERE EMAIL_USU = ? AND SENHA_USU = ?");
            $select->bind_param("ss", $email, $senha);
            $select->execute();
            $resultado = $select->get_result();
            return $resultado->fetch_assoc();
        }
    }
?>