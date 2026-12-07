<?php

session_start();


include_once __DIR__ . '/../config/conection.php';
include_once __DIR__ . '/../config/url.php';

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
