<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AcessoController;

// Troca de idioma global (PT ou ES)
Route::post('/idioma', [AcessoController::class, 'trocarIdioma'])->name('idioma.trocar');

// Tela 01: Inicial / Boas-vindas
Route::get('/', [AcessoController::class, 'telaInicial'])->name('tela.inicial');

// Tela de Primeiro Acesso (Cadastro do Responsável com Parentesco)
Route::get('/primeiro-acesso', [AcessoController::class, 'formPrimeiroAcesso'])->name('primeiro.acesso');
Route::post('/primeiro-acesso', [AcessoController::class, 'salvarPrimeiroAcesso'])->name('primeiro.acesso.salvar');

// Tela 02: Login
Route::get('/login', [AcessoController::class, 'formLogin'])->name('login');
Route::post('/login', [AcessoController::class, 'autenticar'])->name('login.entrar');

// Tela 03: Modo de Acesso (Escolher entre Responsável, Estudante ou Professor)
Route::get('/modo-acesso', [AcessoController::class, 'telaModoAcesso'])->name('modo.acesso');
Route::post('/modo-acesso', [AcessoController::class, 'selecionarPerfil'])->name('modo.acesso.selecionar');

// Tela 05: Tela Principal do Responsável
Route::get('/inicio', [AcessoController::class, 'telaPrincipal'])->name('tela.principal');

// Sair com segurança
Route::post('/sair', [AcessoController::class, 'sair'])->name('sair');