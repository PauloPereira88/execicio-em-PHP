<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../CSS/global.css">
    <title>Cadastro de Veiculo</title>
</head>
<body>

    <h1>Cadastro de ANIMAIS</h1>
    <div class="veiculos">
        <div class="carro">
            <a href="../../CARRO/view/cadastro-carro.php"><span>CARRO</span></a>
        </div>
        <div class="moto">
            <a href="../../MOTO/view/cadastro-moto.php"><span>MOTO</span></a>
        </div>
        <div class="tipo">
            <a href="../../ONIBUS/view/cadastro-tipo.php"><span>Tipo</span></a>
        </div>
        <div class="usuario">
            <a href="../../USUARIO/view/cadastro-usuario.php"><span>Usuario</span></a>
        </div>
        <div class="animal">
            <a href="./cadastro-animal.php"><span>Animal</span></a>
        </div>
    </div>

    <div class="formulario">
        <form id="FormCadastro">
            <label for="nome">Nome:</label>
            <input type="text" name="nome" placeholder="Nome do Animal" require>

            <label for="raca">Raça:</label>
            <input type="text" name="raca" placeholder="Raça do Animal" require>

            <label for="cor">Cor:</label>
            <input type="text" name="cor" placeholder="Cor do Animal" require>

            <div class="butons">
                <div class="listar">
                    <a href="./listagem-animal.php">LISTAR</a>
                </div>
                <button type="reset">LIMPAR</button>
                <button type="submit">ENVIAR</button>
            </div>
        </form>
    </div>
    
    <script src="../JS/cadastro-animal.js"></script>
</body>
</html>