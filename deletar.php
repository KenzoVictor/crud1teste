<?php
    include 'conexao.php';
    if(isset($_GET['id'])){
        $id = intval($_GET['id']);
        $sql = "DELETE FROM crud1 WHERE id = $id";
        if($conn->query($sql) === TRUE){
            header("Location: index.php");
            exit();
        } else {
            echo "Erro ao deletar dados: " . $conn->error;
        }
    } else {
        header("Location: index.php");
        exit();
    }
?>