@php
    $idioma = session('idioma', 'PT');
@endphp

<header class="topo-global">
    <a href="{{ route('tela.inicial') }}" class="marca">
        <span>📘 Tríade Digital</span>
    </a>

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
</header>