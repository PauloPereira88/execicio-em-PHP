<?php

require '../model/Database.php';

class Animal {
    public ?int $id_animal = null;
    public string $nome = '';
    public string $raca = '';
    public string $cor = '';

    public function cadastrar() {
        $db = new Database('animal');

        $res = $db->insert([
            "nome" => $this->nome,
            "raca" => $this->raca,
            "cor" => $this->cor
        ]);

        return $res;
    }

    public function buscar() {
        $db = new Database('animal');

        $stmt = $db->select();

        return $stmt;
    }

    public function editar_por_id($id) {
        $db = new Database('animal');
        $res = $db->execute("SELECT * FROM animal WHERE id_animal = ?", [$id]);

        return $res ? $res->fetch(\PDO::FETCH_ASSOC) : false;
    }

    public function editar() {
        $db = new Database('animal');

        $res = $db->update(
            "id_animal = '{$this->id_animal}'",
            [
                "nome" => $this->nome,
                "raca" => $this->raca,
                "cor" => $this->cor
            ]
        );

        return $res;
    }

    public function buscar_por_id($id_animal) {
        $db = new Database('animal');

        $res = $db->select_one_with_where("id_animal = '{$id_animal}'");

        if ($res) {
            return $res;
        } else {
            return false;
        }
    }

    public function excluir($id_animal) {
        $db =new Database('animal');

        $res = $db->delete("id_animal = '{$id_animal}'");

        return $res;
    }
}
