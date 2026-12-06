// Função nativa do navegador para ler textos em voz alta (Text-to-Speech)
function lerTexto(texto, idioma) {
    if (!('speechSynthesis' in window)) {
        alert('Seu navegador não suporta leitura em voz alta.');
        return;
    }

    // Se já estiver falando, para o áudio
    if (window.speechSynthesis.speaking) {
        window.speechSynthesis.cancel();
        return;
    }

    const fala = new SpeechSynthesisUtterance(texto);
    fala.lang = idioma === 'ES' ? 'es-ES' : 'pt-BR';
    fala.rate = 0.95; // Leitura um pouco mais calma para facilitar compreensão
    window.speechSynthesis.speak(fala);
}

// Lê todo o conteúdo principal da tela atual
function ouvirTelaAtual(idioma) {
    const areaLeitura = document.getElementById('conteudo-leitura');
    if (areaLeitura) {
        lerTexto(areaLeitura.innerText, idioma);
    }
}

// Controla a seleção dos botões de parentesco na tela de Primeiro Acesso
function selecionarParentesco(valor, botaoClicado) {
    document.getElementById('input-parentesco').value = valor;

    // Atualiza o visual dos botões
    const botoes = document.querySelectorAll('.opcao-parentesco');
    botoes.forEach(btn => btn.classList.remove('selecionado'));
    botaoClicado.classList.add('selecionado');

    // Mostra ou esconde o campo de texto livre se escolher "OUTRO"
    const boxOutro = document.getElementById('box-parentesco-outro');
    const inputOutro = document.getElementById('input-parentesco-outro');

    if (valor === 'OUTRO') {
        boxOutro.style.display = 'block';
        inputOutro.required = true;
    } else {
        boxOutro.style.display = 'none';
        inputOutro.required = false;
        inputOutro.value = '';
    }
}