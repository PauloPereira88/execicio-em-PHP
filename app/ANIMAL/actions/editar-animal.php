<?php 

require '../controller/Animal.php';
header('Content-Type: application/json');

if ( isset($_GET['id']) ) {

    $id = $_GET['id'];
    $objType = new Animal();
    $dados = $objType->editar_por_id($id);

    if( $dados == false ){
        http_response_code(400);
        $array = [
            "status" => 400,
            "msg" => "Animal Inexistente!",
        ];
    }else{
        $array = [
            "status" => 200,
            "msg" => "Dados Requisitados com Sucesso!",
            "data" => $dados
        ];
    }
    echo json_encode($array);
    exit;
}

if(isset($_POST) && isset($_POST['id_animal'])){

    $id_animal = $_POST['id_animal'];
    $nome = $_POST['nome'] ?? '';
    $raca = $_POST['raca'] ?? '';
    $cor = $_POST['cor'] ?? '';

    $objType = new Animal();
    $objType->id_animal = (int) $id_animal;
    $objType->nome = $nome;
    $objType->raca = $raca;
    $objType->cor = $cor;

    try {
        $res = $objType->editar();
        $array = [
            "status" => 200,
            "msg" => "Animal Atualizado com Sucesso!"
        ];
        echo json_encode($array);
    }
    catch (Exception $err) {
        http_response_code(400);
        $array = [
            "status" => 400,
            "msg" => "Erro ao Atualizar: " . $err->getMessage()
        ];
        echo json_encode($array);
    }
    exit;
}