document.getElementById("FormCadastro").addEventListener('submit', async function(e) {
    e.preventDefault();

    const formData = new FormData(this);

    try {
        const response = await fetch('../actions/cadastro-animal.php', {
            method: 'POST',
            body: formData
        });

        const resultado = await response.json();
        alert(resultado.message);
        window.location.href = './listagem-animal.php';

    } catch (error) {
        console.error("Erro na Requisição:", error);
        alert("ERRO na Requisição. Verifique a Conexão com o Servidor.");
    }
});