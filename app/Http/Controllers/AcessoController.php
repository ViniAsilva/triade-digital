<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AcessoController extends Controller
{
    // Salva o idioma escolhido (PT ou ES) na sessão
    public function trocarIdioma(Request $request)
    {
        $idioma = $request->input('idioma') === 'ES' ? 'ES' : 'PT';
        session(['idioma' => $idioma]);
        return back();
    }

    // TELA 01: Página Inicial
    public function telaInicial()
    {
        return view('telas.inicial');
    }

    // TELA DE PRIMEIRO ACESSO: Exibe formulário de cadastro do responsável
    public function formPrimeiroAcesso()
    {
        return view('telas.primeiro_acesso');
    }

    // TELA DE PRIMEIRO ACESSO: Grava responsável, vínculo e tipo de parentesco no MySQL
    public function salvarPrimeiroAcesso(Request $request)
    {
        $request->validate([
            'nome_completo'       => 'required|string|max:150',
            'cpf'                 => 'required|string|max:14',
            'telefone_sms'        => 'required|string|max:20',
            'matricula_estudante' => 'required|string|max:30',
            'parentesco'          => 'required|in:PAI,MAE,AVO_A,TUTOR_LEGAL,OUTRO',
            'parentesco_outro'    => 'required_if:parentesco,OUTRO|nullable|string|max:50',
            'senha'               => 'required|string|min:4',
        ]);

        // 1. Verifica se o estudante existe pela matrícula cadastrada pela escola
        $estudante = DB::table('usuarios')
            ->where('matricula', $request->matricula_estudante)
            ->first();

        if (!$estudante) {
            return back()
                ->withInput()
                ->withErrors(['matricula_estudante' => 'Matrícula do estudante não encontrada na escola.']);
        }

        // 2. Verifica se o responsável já tem pré-cadastro por CPF ou cria um novo registro
        $responsavel = DB::table('usuarios')->where('cpf', $request->cpf)->first();

        if ($responsavel) {
            $responsavelId = $responsavel->id;
            DB::table('usuarios')->where('id', $responsavelId)->update([
                'nome_completo'             => $request->nome_completo,
                'telefone_sms'              => $request->telefone_sms,
                'senha'                     => Hash::make($request->senha),
                'primeiro_acesso_concluido' => true,
                'idioma'                    => session('idioma', 'PT'),
                'updated_at'                => now(),
            ]);
        } else {
            $responsavelId = DB::table('usuarios')->insertGetId([
                'nome_completo'             => $request->nome_completo,
                'cpf'                       => $request->cpf,
                'telefone_sms'              => $request->telefone_sms,
                'senha'                     => Hash::make($request->senha),
                'primeiro_acesso_concluido' => true,
                'idioma'                    => session('idioma', 'PT'),
                'created_at'                => now(),
                'updated_at'                => now(),
            ]);
        }

        // 3. Garante que o usuário tenha o perfil RESPONSAVEL na tabela usuario_perfis
        DB::table('usuario_perfis')->updateOrInsert([
            'usuario_id' => $responsavelId,
            'perfil'     => 'RESPONSAVEL',
        ]);

        // 4. Salva o vínculo Responsável <-> Estudante com o Tipo de Parentesco
        DB::table('responsaveis_estudantes')->updateOrInsert(
            [
                'responsavel_id' => $responsavelId,
                'estudante_id'   => $estudante->id,
            ],
            [
                'parentesco'       => $request->parentesco,
                'parentesco_outro' => $request->parentesco === 'OUTRO' ? $request->parentesco_outro : null,
                'updated_at'       => now(),
                'created_at'       => now(),
            ]
        );

        // 5. Loga o usuário na sessão e vai para a Tela 03 (Modo de Acesso)
        session(['usuario_id' => $responsavelId]);

        return redirect()->route('modo.acesso');
    }

    // TELA 02: Exibe formulário de Login
    public function formLogin()
    {
        return view('telas.login');
    }

    // TELA 02: Valida CPF ou Matrícula + Senha
    public function autenticar(Request $request)
    {
        $request->validate([
            'identificador' => 'required|string',
            'senha'         => 'required|string',
        ]);

        $identificador = trim($request->identificador);

        $usuario = DB::table('usuarios')
            ->where('cpf', $identificador)
            ->orWhere('matricula', $identificador)
            ->first();

        if (!$usuario || !$usuario->senha || !Hash::check($request->senha, $usuario->senha)) {
            return back()
                ->withInput()
                ->withErrors(['identificador' => 'CPF/Matrícula ou senha inválidos.']);
        }

        session([
            'usuario_id' => $usuario->id,
            'idioma'     => $usuario->idioma,
        ]);

        return redirect()->route('modo.acesso');
    }

    // TELA 03: Modo de Acesso (Mostra apenas os perfis vinculados ao usuário)
    public function telaModoAcesso()
    {
        $usuarioId = session('usuario_id');
        if (!$usuarioId) {
            return redirect()->route('login');
        }

        $perfis = DB::table('usuario_perfis')
            ->where('usuario_id', $usuarioId)
            ->pluck('perfil')
            ->toArray();

        return view('telas.modo_acesso', compact('perfis'));
    }

    // TELA 03: Salva o perfil escolhido e direciona para a Tela Principal
    public function selecionarPerfil(Request $request)
    {
        $perfil = $request->input('perfil');
        session(['perfil_ativo' => $perfil]);

        return redirect()->route('tela.principal');
    }

    // TELA 05: Tela Principal do Usuário
    public function telaPrincipal()
    {
        $usuarioId = session('usuario_id');
        if (!$usuarioId) {
            return redirect()->route('login');
        }

        $usuario = DB::table('usuarios')->where('id', $usuarioId)->first();

        // Busca os filhos/netos vinculados ao responsável com a turma e o parentesco
        $dependentes = DB::table('responsaveis_estudantes')
            ->join('usuarios as estudante', 'estudante.id', '=', 'responsaveis_estudantes.estudante_id')
            ->leftJoin('turma_estudante', 'turma_estudante.estudante_id', '=', 'estudante.id')
            ->leftJoin('turmas', 'turmas.id', '=', 'turma_estudante.turma_id')
            ->where('responsaveis_estudantes.responsavel_id', $usuarioId)
            ->select(
                'estudante.id',
                'estudante.nome_completo',
                'responsaveis_estudantes.parentesco',
                'responsaveis_estudantes.parentesco_outro',
                'turmas.nome as turma_nome'
            )
            ->get();

        // Busca o comunicado urgente mais recente
        $comunicadoUrgente = DB::table('comunicados')
            ->where('urgente', true)
            ->orderByDesc('created_at')
            ->first();

        return view('telas.principal', compact('usuario', 'dependentes', 'comunicadoUrgente'));
    }

    // Encerra a sessão
    public function sair()
    {
        session()->flush();
        return redirect()->route('tela.inicial');
    }
}