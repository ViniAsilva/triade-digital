<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tríade Digital</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @php $idioma = session('idioma', 'PT'); @endphp
    @include('telas.topo')

    <main id="conteudo-leitura" class="container-central">
        <h1 class="titulo-grande">
            {{ $idioma === 'PT' ? 'Acompanhe a escola de onde estiver' : 'Acompaña la escuela desde donde estés' }}
        </h1>
        <p class="subtitulo">
            {{ $idioma === 'PT'
                ? 'Plataforma gratuita da rede pública municipal para responsáveis, estudantes e professores.'
                : 'Plataforma gratuita de la red pública municipal para responsables, estudiantes y profesores.' }}
        </p>

        <div class="grid-2" style="max-width: 600px; margin: 0 auto 16px auto;">
            <a href="{{ route('login') }}" class="btn-primario">
                › {{ $idioma === 'PT' ? 'Entrar' : 'Ingresar' }}
            </a>
            <a href="{{ route('primeiro.acesso') }}" class="btn-secundario">
                👤 {{ $idioma === 'PT' ? 'Primeiro acesso' : 'Primer acceso' }}
            </a>
        </div>

        <div style="max-width: 600px; margin: 0 auto 32px auto;">
            <button type="button" class="btn-cinza" onclick="ouvirTelaAtual('{{ $idioma }}')">
                🔊 {{ $idioma === 'PT' ? 'Ouvir como funciona' : 'Escuchar cómo funciona' }}
            </button>
        </div>

        <div class="grid-2">
            <div class="card-info">
                <strong>🔊 {{ $idioma === 'PT' ? 'Ouvir em voz alta' : 'Escuchar en voz alta' }}</strong>
                <p style="font-size: 14px; color: #64748B; margin-top: 4px;">
                    {{ $idioma === 'PT' ? 'Toque no alto-falante em qualquer tela' : 'Toca el altavoz en cualquier pantalla' }}
                </p>
            </div>
            <div class="card-info">
                <strong>🌐 {{ $idioma === 'PT' ? 'Português e espanhol' : 'Portugués y español' }}</strong>
                <p style="font-size: 14px; color: #64748B; margin-top: 4px;">
                    {{ $idioma === 'PT' ? 'Comunicados e conversas traduzidos' : 'Comunicados y mensajes traducidos' }}
                </p>
            </div>
            <div class="card-info">
                <strong>📄 {{ $idioma === 'PT' ? 'Notas e presença' : 'Notas y asistencia' }}</strong>
                <p style="font-size: 14px; color: #64748B; margin-top: 4px;">
                    {{ $idioma === 'PT' ? 'Boletim, faltas e ocorrências' : 'Boletín, faltas y ocurrencias' }}
                </p>
            </div>
            <div class="card-info">
                <strong>💬 {{ $idioma === 'PT' ? 'Falar com a escola' : 'Hablar con la escuela' }}</strong>
                <p style="font-size: 14px; color: #64748B; margin-top: 4px;">
                    {{ $idioma === 'PT' ? 'Chat seguro com horário de atendimento' : 'Chat seguro con horario de atención' }}
                </p>
            </div>
        </div>

        <p style="margin-top: 32px; font-size: 13px; color: #64748B;">
            {{ $idioma === 'PT'
                ? 'Leve: funciona em celulares simples e com internet lenta.'
                : 'Ligero: funciona en celulares simples y con internet lento.' }}
        </p>
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>