<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Primeiro Acesso — Tríade Digital</title>
    <link rel="stylesheet" href="{{ asset('css/estilo.css') }}">
</head>
<body>
    @php $idioma = session('idioma', 'PT'); @endphp
    @include('telas.topo')

    <main id="conteudo-leitura" class="container-central">
        <div class="card-form">
            <h2 style="font-size: 24px; margin-bottom: 6px;">
                {{ $idioma === 'PT' ? 'Primeiro acesso do responsável' : 'Primer acceso del responsable' }}
            </h2>
            <p style="font-size: 14px; color: #64748B; margin-bottom: 20px;">
                {{ $idioma === 'PT'
                    ? 'Informe seus dados, a matrícula do estudante e o seu parentesco.'
                    : 'Ingrese sus datos, la matrícula del estudiante y su parentesco.' }}
            </p>

            @if ($errors->any())
                <div class="alerta-erro">
                    @foreach ($errors->all() as $erro)
                        <div>• {{ $erro }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('primeiro.acesso.salvar') }}" method="POST">
                @csrf

                <div class="grupo-campo">
                    <label>{{ $idioma === 'PT' ? 'Seu nome completo' : 'Su nombre completo' }}</label>
                    <input type="text" name="nome_completo" value="{{ old('nome_completo') }}" required
                           placeholder="Ex: Francisca da Silva">
                </div>

                <div class="grupo-campo">
                    <label>CPF</label>
                    <input type="text" name="cpf" value="{{ old('cpf') }}" required
                           placeholder="111.111.111-11">
                </div>

                <div class="grupo-campo">
                    <label>{{ $idioma === 'PT' ? 'Celular (para receber avisos)' : 'Celular (para recibir avisos)' }}</label>
                    <input type="text" name="telefone_sms" value="{{ old('telefone_sms') }}" required
                           placeholder="(87) 99999-9999">
                </div>

                <div class="grupo-campo">
                    <label>{{ $idioma === 'PT' ? 'Matrícula do estudante' : 'Matrícula del estudiante' }}</label>
                    <input type="text" name="matricula_estudante" value="{{ old('matricula_estudante') }}" required
                           placeholder="Ex: 2026001">
                </div>

                <!-- CAMPO DE PARENTESCO -->
                <div class="grupo-campo">
                    <label>{{ $idioma === 'PT' ? 'Qual é o seu parentesco com o estudante?' : '¿Cuál es su parentesco con el estudiante?' }}</label>
                    <input type="hidden" name="parentesco" id="input-parentesco" value="{{ old('parentesco', 'MAE') }}">

                    <div class="grade-parentesco">
                        <button type="button" class="opcao-parentesco {{ old('parentesco', 'MAE') === 'MAE' ? 'selecionado' : '' }}"
                                onclick="selecionarParentesco('MAE', this)">
                            {{ $idioma === 'PT' ? 'Mãe' : 'Madre' }}
                        </button>
                        <button type="button" class="opcao-parentesco {{ old('parentesco') === 'PAI' ? 'selecionado' : '' }}"
                                onclick="selecionarParentesco('PAI', this)">
                            {{ $idioma === 'PT' ? 'Pai' : 'Padre' }}
                        </button>
                        <button type="button" class="opcao-parentesco {{ old('parentesco') === 'AVO_A' ? 'selecionado' : '' }}"
                                onclick="selecionarParentesco('AVO_A', this)">
                            {{ $idioma === 'PT' ? 'Avó / Avô' : 'Abuela / Abuelo' }}
                        </button>
                        <button type="button" class="opcao-parentesco {{ old('parentesco') === 'TUTOR_LEGAL' ? 'selecionado' : '' }}"
                                onclick="selecionarParentesco('TUTOR_LEGAL', this)">
                            {{ $idioma === 'PT' ? 'Tutor(a) legal' : 'Tutor(a) legal' }}
                        </button>
                        <button type="button" style="grid-column: span 2;"
                                class="opcao-parentesco {{ old('parentesco') === 'OUTRO' ? 'selecionado' : '' }}"
                                onclick="selecionarParentesco('OUTRO', this)">
                            {{ $idioma === 'PT' ? 'Outro tipo de parentesco' : 'Otro tipo de parentesco' }}
                        </button>
                    </div>
                </div>

                <!-- Campo que só aparece se clicar em "Outro tipo de parentesco" -->
                <div class="grupo-campo" id="box-parentesco-outro" style="display: {{ old('parentesco') === 'OUTRO' ? 'block' : 'none' }};">
                    <label>{{ $idioma === 'PT' ? 'Escreva qual é o parentesco' : 'Escriba cuál es el parentesco' }}</label>
                    <input type="text" name="parentesco_outro" id="input-parentesco-outro"
                           value="{{ old('parentesco_outro') }}"
                           placeholder="Ex: Tia, Irmão, Padrasto...">
                </div>

                <div class="grupo-campo">
                    <label>{{ $idioma === 'PT' ? 'Crie uma senha de acesso' : 'Cree una contraseña de acceso' }}</label>
                    <input type="password" name="senha" required placeholder="Mínimo 4 dígitos">
                </div>

                <button type="submit" class="btn-primario" style="width: 100%; margin-top: 8px;">
                    {{ $idioma === 'PT' ? 'Concluir cadastro' : 'Completar registro' }}
                </button>
            </form>

            <p style="text-align: center; margin-top: 16px; font-size: 14px;">
                <a href="{{ route('login') }}" style="color: #2B4C9B; font-weight: 600;">
                    {{ $idioma === 'PT' ? 'Já tenho senha, quero entrar' : 'Ya tengo contraseña, quiero ingresar' }}
                </a>
            </p>
        </div>
    </main>

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>