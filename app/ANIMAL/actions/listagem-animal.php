<?php

require_once "../controller/Animal.php";

$objAnimal = new Animal();

$res = $objAnimal->buscar();

echo json_encode($res ?: [], JSON_UNESCAPED_UNICODE | JSON_INVALID_UTF8_SUBSTITUTE);