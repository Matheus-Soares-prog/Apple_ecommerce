const campoNome = document.getElementById("nome");

campoNome.oninput = function() {
    campoNome.style.borderColor = "#0066cc";
    campoNome.style.backgroundColor = "#f0f7ff";
};

const campoEmail = document.getElementById("email");

campoEmail.oninput = function() {
    campoEmail.style.borderColor = "#0066cc";
    campoEmail.style.backgroundColor = "#f0f7ff";
};

const campoTelefone = document.getElementById("telefone");

campoTelefone.oninput = function() {
    campoTelefone.style.borderColor = "#0066cc";
    campoTelefone.style.backgroundColor = "#f0f7ff";
};

const seletorAssunto = document.getElementById("assunto");

seletorAssunto.onchange = function() {
    seletorAssunto.style.borderColor = "#0066cc";
    seletorAssunto.style.backgroundColor = "#f0f7ff";
    seletorAssunto.style.fontWeight = "600";
};

const campoMensagem = document.getElementById("mensagem");

campoMensagem.oninput = function() {
    campoMensagem.style.borderColor = "#0066cc";
    campoMensagem.style.backgroundColor = "#f0f7ff";
};