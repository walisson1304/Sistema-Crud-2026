// Confirmação de exclusão exigida no enunciado
function confirmarExclusao() {
    return confirm("Tem certeza que deseja excluir este produto?");
}

// Validação simples do formulário no cliente
function validarFormulario(form) {
    const nome = form.nome.value.trim();
    const descricao = form.descricao.value.trim();
    const categoria = form.categoria.value.trim();
    const quantidade = parseInt(form.quantidade.value, 10);
    const preco = parseFloat(form.preco.value);

    if (!nome || !descricao || !categoria) {
        alert("Preencha nome, descrição e categoria.");
        return false;
    }
    if (isNaN(quantidade) || quantidade < 0) {
        alert("Informe uma quantidade válida.");
        return false;
    }
    if (isNaN(preco) || preco < 0) {
        alert("Informe um preço válido.");
        return false;
    }
    return true;
}

// Esconde mensagem de sucesso após 3 segundos
document.addEventListener("DOMContentLoaded", () => {
    const alerta = document.querySelector(".alerta:not(.erro)");
    if (alerta) {
        setTimeout(() => alerta.style.display = "none", 3000);
    }
});
