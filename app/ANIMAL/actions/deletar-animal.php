<?php 

require '../controller/Animal.php';
header('Content-Type: application/json');

if (isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);

    $animal = new Animal();

    $sucesso = $animal->excluir($id);

    if ($sucesso) {
        echo json_encode(['sucesso' => true]);
    } else {
        echo json_encode(['sucesso' => false, 'erro' => 'Não foi Possivel Excluir o Animal do Banco de Dados!']);
    }
} else {
    echo json_encode(['sucesso' => false, 'erro' => 'ID Invalido ou não fornecido!']);
}
