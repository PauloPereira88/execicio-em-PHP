async function carregarDadosAnimal(id_animal) {
    try {
        const resposta = await fetch('../actions/editar-animal.php?id=' +(id_animal));
        const animal = await resposta.json();

        if (resposta.ok && animal.status === 200) {
            document.getElementById("id_animal").value = animal.data.id_animal;
            document.getElementById("nome").value = animal.data.nome;
            document.getElementById("raca").value = animal.data.raca;
            document.getElementById("cor").value = animal.data.cor;
        } else {
            alert(animal.msg || "Não foi possível carregar os dados do Animal.");
            window.location.href = './listagem-animal.php';
        }
    } catch (error) {
        console.error("Erro ao carregar dados do Animal:", error);
    }
}

window.addEventListener("DOMContentLoaded", function() {
    const parametros = new URLSearchParams(window.location.search);

    const id_animal = parametros.get("id");

    carregarDadosAnimal(id_animal);
});

let formulario = document.getElementById("formEdicaoAnimal");

formulario.addEventListener("submit", async function (event) {
    event.preventDefault();

    const formData = new FormData(formulario);

    try {
        let response = await fetch('../actions/editar-animal.php', {
            method: 'POST',
            body: formData
        });

        let result = await response.json();

        if (response.status == 400) {
            alert(result.msg);
        } else {
            alert(result.msg);
            window.location.href = './listagem-animal.php';
        }
    } catch (error) {
        console.log(error);
    }
})