<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/global.css">
    <title>Editar Animal</title>
</head>
<body>

    <h1>Editar Animal</h1>

    <div class="formulario">
        <form id="formEdicaoAnimal" action="#" method="POST">
            <input type="hidden" name="id_animal" id="id_animal">
            
            <label for="nome">Nome:</label>
            <input type="text" id="nome" name="nome">

            <label for="raca">Raça:</label>
            <input type="text" id="raca" name="raca">

            <label for="cor">Cor:</label>
            <input type="text" id="cor" name="cor">

            <div class="butons">
                <button type="submit" id="salvar" name="salvar">SALVAR</button>
                <button class="listar">
                    <a href="../tela-animal.php">LISTAR</a>
                </button>
            </div>
        </form>
    </div>
    
    <script defer src="../JS/editar-animal.js"></script>
</body>
</html>