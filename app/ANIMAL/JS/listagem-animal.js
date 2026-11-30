async function listagemAnimal() {
  try {
    const resposta = await fetch('../actions/listagem-animal.php');
    const animais = await resposta.json();

    const bodyTable = document.getElementById("bodyTable");
    bodyTable.innerHTML = "";

    animais.forEach((animal) => {
      const tr = document.createElement("tr");

      tr.innerHTML = `
        <td nowrap>${animal.id_animal}</td>
        <td nowrap>${animal.nome ?? ""}</td>
        <td nowrap>${animal.raca ?? ""}</td>
        <td nowrap>${animal.cor ?? ""}</td>
        <td>
            <div class="buttons">
                <div class="verde">
                  <a href="../view/editar-animal.php?id=${animal.id_animal}">EDITAR</a>
                </div>
                <div class="vermelho">
                  <button onclick="deletarAnimal(${animal.id_animal}, this)">EXCLUIR</button>
                </div>
            </div>
        </td>
      `;

      bodyTable.appendChild(tr);
    });

  } catch (error) {
    console.error("Erro ao Carregar Lista:", error);
  }
}

async function deletarAnimal(id, botao) {
  if (!confirm("Tem certeza que deseja excluir este Animal?")) {
    return; 
  }

  try {
    
    const resposta = await fetch(`../actions/deletar-animal.php?id=${id}`);
    const resultado = await resposta.json();

    if (resultado.sucesso) {
      
      const linha = botao.closest('tr');
      linha.remove();
      alert("Animal excluído com sucesso!");
    } else {
      alert("Erro ao excluir: " + resultado.erro);
    }
  } catch (error) {
    console.error("Erro na requisição:", error);
    alert("Erro de comunicação com o servidor.");
  }
}

window.addEventListener("DOMContentLoaded", listagemAnimal);