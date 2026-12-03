<?php

session_start();


include_once __DIR__ . '/../config/conection.php';
include_once __DIR__ . '/../config/url.php';

$contacts = [];

$query = "SELECT * FROM contacts";
$stmt = $conn->prepare($query);

$stmt->execute();

$contacts = $stmt->fetchAll();
