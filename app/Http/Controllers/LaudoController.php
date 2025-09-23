<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Laudo;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LaudoController extends Controller
{
    public function create()
    {
        return view('cadastrar-laudo');
    }

     public function index()
    {
        // 1. Pega o ID do usuário que está logado
        $usuarioId = Auth::id();

        // 2. Busca no banco de dados todos os laudos onde 'usuario_id' é igual ao do usuário logado
        //    e ordena pelos mais recentes primeiro.
        $laudos = Laudo::where('usuario_id', $usuarioId)
                       ->orderBy('created_at', 'desc')
                       ->get();

        // 3. Retorna a view (que vamos criar no próximo passo) e envia a lista de laudos para ela
        return view('laudos.index', ['laudos' => $laudos]);
    }

    public function store(Request $request)
    {
        // 1. VALIDAÇÃO DOS DADOS DO FORMULÁRIO
        $validated = $request->validate([
            'nome' => 'required|string|max:120',
            'data-nascimento' => 'required|date',
            'rg' => 'required|string|max:20',
            'cpf' => 'required|string|max:20',
            'medico' => 'required|string|max:120',
            'crm' => 'required|string|max:20',
            'especialidade' => 'required|string|max:120',
            'contato-medico' => 'required|string|max:20',
            'detalhes' => 'required|string',
            'diagnostico' => 'required|string|max:120',
        ]);

        // 2. GERAÇÃO DO PDF
        // Vamos precisar de uma view para o template, vamos chamá-la de 'pdf.laudo-template'
        $pdf = PDF::loadView('pdf.laudo-template', ['dados' => $validated]);
        
        // 3. SALVAMENTO DO ARQUIVO PDF GERADO
        $nomeArquivo = Str::slug($validated['nome']) . '-' . now()->timestamp . '.pdf';
        $caminho = 'laudos/' . $nomeArquivo;
        Storage::disk('public')->put($caminho, $pdf->output());

        // 4. CRIAÇÃO DO REGISTRO NO BANCO DE DADOS
        // Mapeando os nomes dos campos da validação para os nomes das colunas
        Laudo::create([
            'usuario_id' => Auth::id(),
            'nome' => $validated['nome'],
            'data_nascimento' => $validated['data-nascimento'],
            'rg' => $validated['rg'],
            'cpf' => $validated['cpf'],
            'medico' => $validated['medico'],
            'crm' => $validated['crm'],
            'especialidade' => $validated['especialidade'],
            'contato_medico' => $validated['contato-medico'],
            'detalhes' => $validated['detalhes'],
            'diagnostico' => $validated['diagnostico'],
            'arquivo_pdf' => $caminho,
            'condicao' => 'pendente',
        ]);
        
        // 5. EXIBIÇÃO DO PDF GERADO
        // O método stream() tenta abrir o PDF direto no navegador.
        return $pdf->stream($nomeArquivo);
    }
}