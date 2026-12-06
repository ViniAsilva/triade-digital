<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Entrar — Tríade Digital</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @php $idioma = session('idioma', 'PT'); @endphp
    @include('telas.topo')

    <main id="conteudo-leitura" class="container-central">
        <div class="card-form">
            <h2 style="font-size: 26px; margin-bottom: 6px;">
                {{ $idioma === 'PT' ? 'Entrar' : 'Ingresar' }}
            </h2>
            <p style="font-size: 14px; color: #64748B; margin-bottom: 20px;">
                {{ $idioma === 'PT'
                    ? 'Digite seus dados. Se preferir, toque em "Ouvir tela".'
                    : 'Ingrese sus datos. Si prefiere, toque en "Escuchar pantalla".' }}
            </p>

            @if ($errors->any())
                <div class="alerta-erro">
                    @foreach ($errors->all() as $erro)
                        <div>{{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.entrar') }}" method="POST">
                @csrf

                <div class="grupo-campo">
                    <label>{{ $idioma === 'PT' ? 'CPF ou Matrícula' : 'CPF o Matrícula' }}</label>
                    <input type="text" name="identificador" value="{{ old('identificador') }}" required
                           placeholder="111.111.111-11">
                </div>

                <div class="grupo-campo">
                    <label>{{ $idioma === 'PT' ? 'Senha' : 'Contraseña' }}</label>
                    <input type="password" name="senha" required placeholder="Sua senha">
                </div>

                <button type="submit" class="btn-primario" style="width: 100%; margin-bottom: 12px;">
                    › {{ $idioma === 'PT' ? 'Entrar' : 'Ingresar' }}
                </button>
            </form>

            <a href="{{ route('primeiro.acesso') }}" class="btn-secundario" style="width: 100%; margin-bottom: 16px;">
                {{ $idioma === 'PT' ? 'Fazer primeiro acesso' : 'Hacer primer acceso' }}
            </a>

            <div style="background: #E8EEF8; padding: 14px; border-radius: 10px; font-size: 13px; color: #1E3A7A;">
                <strong>🔊 {{ $idioma === 'PT' ? 'Precisa de ajuda?' : '¿Necesita ayuda?' }}</strong><br>
                {{ $idioma === 'PT'
                    ? 'Procure a secretaria da escola. Ela faz o seu primeiro acesso com você.'
                    : 'Acuda a la secretaría de la escuela. Ellos hacen su primer acceso con usted.' }}
            </div>
        </div>
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>