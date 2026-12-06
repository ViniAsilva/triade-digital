<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modo de Acesso — Tríade Digital</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @php $idioma = session('idioma', 'PT'); @endphp
    @include('telas.topo')

    <main id="conteudo-leitura" class="container-central">
        <h1 class="titulo-grande" style="font-size: 30px;">
            {{ $idioma === 'PT' ? 'Como você quer entrar?' : '¿Cómo quieres ingresar?' }}
        </h1>
        <p class="subtitulo">
            {{ $idioma === 'PT'
                ? 'Aparecem só os perfis ligados ao seu cadastro.'
                : 'Aparecen solo los perfiles vinculados a su registro.' }}
        </p>

        <div class="grid-3">
            @if (in_array('RESPONSAVEL', $perfis))
                <div class="card-info">
                    <h3>👥 {{ $idioma === 'PT' ? 'Responsável' : 'Responsable' }}</h3>
                    <p style="font-size: 14px; color: #64748B; margin: 6px 0 18px 0;">
                        {{ $idioma === 'PT' ? 'Pais, mães, avós e tutores' : 'Padres, madres, abuelos y tutores' }}
                    </p>
                    <form action="{{ route('modo.acesso.selecionar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="perfil" value="RESPONSAVEL">
                        <button type="submit" class="btn-primario" style="width: 100%; margin-bottom: 10px;">
                            › {{ $idioma === 'PT' ? 'Entrar como responsável' : 'Ingresar como responsable' }}
                        </button>
                    </form>
                    <button type="button" class="btn-cinza"
                            onclick="lerTexto('Responsável. Pais, mães, avós e tutores.', '{{ $idioma }}')">
                        🔊 {{ $idioma === 'PT' ? 'Ouvir' : 'Escuchar' }}
                    </button>
                </div>
            @endif

            @if (in_array('ESTUDANTE', $perfis))
                <div class="card-info">
                    <h3>🎓 {{ $idioma === 'PT' ? 'Estudante' : 'Estudiante' }}</h3>
                    <p style="font-size: 14px; color: #64748B; margin: 6px 0 18px 0;">
                        {{ $idioma === 'PT' ? 'Notas, prazos e fórum' : 'Notas, plazos y foro' }}
                    </p>
                    <form action="{{ route('modo.acesso.selecionar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="perfil" value="ESTUDANTE">
                        <button type="submit" class="btn-primario" style="width: 100%; margin-bottom: 10px;">
                            › {{ $idioma === 'PT' ? 'Entrar como estudante' : 'Ingresar como estudiante' }}
                        </button>
                    </form>
                    <button type="button" class="btn-cinza"
                            onclick="lerTexto('Estudante. Notas, prazos e fórum.', '{{ $idioma }}')">
                        🔊 {{ $idioma === 'PT' ? 'Ouvir' : 'Escuchar' }}
                    </button>
                </div>
            @endif

            @if (in_array('PROFESSOR', $perfis))
                <div class="card-info">
                    <h3>✏️ {{ $idioma === 'PT' ? 'Professor' : 'Profesor' }}</h3>
                    <p style="font-size: 14px; color: #64748B; margin: 6px 0 18px 0;">
                        {{ $idioma === 'PT' ? 'Turmas, avisos e mensagens' : 'Clases, avisos y mensajes' }}
                    </p>
                    <form action="{{ route('modo.acesso.selecionar') }}" method="POST">
                        @csrf
                        <input type="hidden" name="perfil" value="PROFESSOR">
                        <button type="submit" class="btn-primario" style="width: 100%; margin-bottom: 10px;">
                            › {{ $idioma === 'PT' ? 'Entrar como professor' : 'Ingresar como profesor' }}
                        </button>
                    </form>
                    <button type="button" class="btn-cinza"
                            onclick="lerTexto('Professor. Turmas, avisos e mensagens.', '{{ $idioma }}')">
                        🔊 {{ $idioma === 'PT' ? 'Ouvir' : 'Escuchar' }}
                    </button>
                </div>
            @endif
        </div>
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>