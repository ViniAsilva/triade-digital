<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Início — Tríade Digital</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @php
        $idioma = session('idioma', 'PT');
        $primeiroDependente = $dependentes->first();

        // Converte o enum do banco para texto amigável
        $rotuloParentesco = 'Estudante';
        if ($primeiroDependente) {
            $rotuloParentesco = match ($primeiroDependente->parentesco) {
                'PAI', 'MAE'  => $idioma === 'PT' ? 'Filho(a)' : 'Hijo(a)',
                'AVO_A'       => $idioma === 'PT' ? 'Neto(a)' : 'Nieto(a)',
                'TUTOR_LEGAL' => 'Tutelado(a)',
                'OUTRO'       => $primeiroDependente->parentesco_outro ?? 'Dependente',
                default       => 'Estudante',
            };
        }
    @endphp

    <div class="layout-dashboard">
        <!-- Menu Lateral -->
        <aside class="sidebar">
            <div>
                <div class="marca">📘 Tríade Digital</div>
                <div class="badge-area">
                    {{ $idioma === 'PT' ? 'Área do Responsável' : 'Área del Responsable' }}
                </div>

                <nav class="menu-lateral">
                    <a href="#" class="ativo">🏠 {{ $idioma === 'PT' ? 'Início' : 'Inicio' }}</a>
                    <a href="#">👥 {{ $idioma === 'PT' ? 'Meus filhos' : 'Mis hijos' }}</a>
                    <a href="#">📄 {{ $idioma === 'PT' ? 'Boletim' : 'Boletín' }}</a>
                    <a href="#">📊 {{ $idioma === 'PT' ? 'Frequência' : 'Asistencia' }}</a>
                    <a href="#">🚩 {{ $idioma === 'PT' ? 'Ocorrências' : 'Ocurrencias' }}</a>
                    <a href="#">📅 {{ $idioma === 'PT' ? 'Calendário' : 'Calendario' }}</a>
                    <a href="#">📢 {{ $idioma === 'PT' ? 'Comunicados' : 'Comunicados' }}</a>
                    <a href="#">💬 Chat</a>
                </nav>
            </div>

            <form action="{{ route('sair') }}" method="POST">
                @csrf
                <button type="submit" class="btn-cinza">
                    🔒 {{ $idioma === 'PT' ? 'Sair com segurança' : 'Salir con seguridad' }}
                </button>
            </form>
        </aside>

        <!-- Conteúdo Principal -->
        <main id="conteudo-leitura" class="conteudo-principal">
            <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
                <div>
                    <h1 style="font-size: 26px;">
                        {{ $idioma === 'PT' ? 'Olá,' : 'Hola,' }} {{ $usuario->nome_completo }}
                    </h1>
                    <p style="font-size: 14px; color: #64748B;">{{ now()->format('d/m/Y') }}</p>
                </div>

                <div class="controles-acessibilidade">
                    <button type="button" class="btn-ouvir" onclick="ouvirTelaAtual('{{ $idioma }}')">
                        🔊 {{ $idioma === 'PT' ? 'Ouvir tela' : 'Escuchar pantalla' }}
                    </button>
                    <form action="{{ route('idioma.trocar') }}" method="POST" class="seletor-idioma">
                        @csrf
                        <button type="submit" name="idioma" value="PT" class="{{ $idioma === 'PT' ? 'ativo' : '' }}">PT</button>
                        <button type="submit" name="idioma" value="ES" class="{{ $idioma === 'ES' ? 'ativo' : '' }}">ES</button>
                    </form>
                </div>
            </div>

            <!-- Tag do Estudante + Parentesco vindo do banco -->
            @if ($primeiroDependente)
                <div style="margin-top: 18px;">
                    <span style="background: #2B4C9B; color: #FFF; padding: 6px 14px; border-radius: 999px; font-size: 13px; font-weight: 600;">
                        {{ $rotuloParentesco }} ({{ $primeiroDependente->nome_completo }}) • {{ $primeiroDependente->turma_nome ?? 'Sem turma' }}
                    </span>
                </div>
            @endif

            <!-- Card de Comunicado Urgente -->
            @if ($comunicadoUrgente)
                @php
                    $tituloAviso = ($idioma === 'ES' && $comunicadoUrgente->titulo_es) ? $comunicadoUrgente->titulo_es : $comunicadoUrgente->titulo_pt;
                    $textoAviso  = ($idioma === 'ES' && $comunicadoUrgente->conteudo_es) ? $comunicadoUrgente->conteudo_es : $comunicadoUrgente->conteudo_pt;
                @endphp

                <div class="card-urgente">
                    <span class="badge-urgente">{{ $idioma === 'PT' ? 'Urgente' : 'Urgente' }}</span>
                    <h3 style="font-size: 17px; margin-bottom: 4px;">📢 {{ $tituloAviso }}</h3>
                    <p style="font-size: 14px; color: #475569; margin-bottom: 14px;">{{ $textoAviso }}</p>

                    <div style="display: flex; gap: 10px; flex-wrap: wrap;">
                        <button type="button" class="btn-primario" style="padding: 10px 18px; font-size: 14px;"
                                onclick="lerTexto('{{ addslashes($tituloAviso . '. ' . $textoAviso) }}', '{{ $idioma }}')">
                            🔊 {{ $idioma === 'PT' ? 'Ouvir aviso' : 'Escuchar aviso' }}
                        </button>
                        <a href="#" class="btn-secundario" style="padding: 10px 18px; font-size: 14px;">
                            › {{ $idioma === 'PT' ? 'Ver aviso completo' : 'Ver aviso completo' }}
                        </a>
                    </div>
                </div>
            @endif

            <!-- Atalhos Rápidos -->
            <div class="grid-3">
                <div class="card-info" style="text-align: center;">📄<br><strong>Boletim</strong></div>
                <div class="card-info" style="text-align: center;">📊<br><strong>Presença</strong></div>
                <div class="card-info" style="text-align: center;">📅<br><strong>Agenda</strong></div>
                <div class="card-info" style="text-align: center;">📢<br><strong>Avisos</strong></div>
                <div class="card-info" style="text-align: center;">💬<br><strong>Professora</strong></div>
                <div class="card-info" style="text-align: center;">🚩<br><strong>Ocorrências</strong></div>
            </div>
        </main>
    </div>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>