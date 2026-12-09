<?php

session_start();

include_once('conection.php');
include_once('url.php');
/** @var string $BASE_URL */

$data = $_POST;

//MODIFICAÇÕES DO BD
if (!empty($data)) {
    //CRIA
    if ($data['type'] == 'create') {
        $name = $data["name"];
        $phone = $data["phone"];
        $observations = $data["observations"];

        $query = "INSERT INTO contacts (name, phone, observations) VALUES (:name,:phone,:observations)";

        $stmt = $conn->prepare($query);

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":observations", $observations);

        try {
            $stmt->execute();
            $_SESSION["msg"] = "Contato criado com sucesso!";
        } catch (PDOException $e) {
            //erro na conexão
            $error = $e->getMessage();
            echo "ERRO: $error";
        }
    } else if ($data["type"] == "edit") {
        //EDITA
        $name = $data['name'];
        $phone = $data['phone'];
        $observations = $data['observations'];
        $id = $data['id'];

        $query = "UPDATE contacts SET name = :name, phone = :phone, observations = :observations WHERE id = :id;";

        $stmt = $conn->prepare($query);

        $stmt->bindParam(":name", $name);
        $stmt->bindParam(":phone", $phone);
        $stmt->bindParam(":observations", $observations);
        $stmt->bindParam(":id", $id);

        try {
            $stmt->execute();
            $_SESSION["msg"] = "Contato atualizado com sucesso!";
        } catch (PDOException $e) {
            //erro na conexão
            $error = $e->getMessage();
            echo "ERRO: $error";
        }
    } else if ($data["type"] == "delete") {
        //DELETA
        $id = $data['id'];

        $query = "DELETE FROM contacts WHERE id = :id";

        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $id);

        try {
            $stmt->execute();
            $_SESSION["msg"] = "Contato excluído com sucesso!";
        } catch (PDOException $e) {
            //erro na conexão
            $error = $e->getMessage();
            echo "ERRO: $error";
        }
    }


    //Redireciona para home
    header("location:" . $BASE_URL . "../index.php");
} else {
    //SELEÇÃO DE DADOS
    $id;

    if (!empty($_GET)) {
        $id = $_GET["id"];
    }
    //RETORNA UM CONTATO
    if (!empty($id)) {
        $query = "SELECT * FROM contacts WHERE id = :id";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(":id", $id);
        $stmt->execute();

        $contato = $stmt->fetch();
    } else {
        //RETORNA TODOS OS CONTATOS
        $contacts = [];

        $query = "SELECT * FROM contacts";
        $stmt = $conn->prepare($query);

        $stmt->execute();

        $contacts = $stmt->fetchAll();
    }
}

//FECHAR CONEÇÃO
$conn = null;