<?php

namespace App\Http\Controllers;

use App\Models\Sala;
use App\Models\LaudoPendente;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class SalaController extends Controller
{
    /**
     * Exibe a lista de salas disponíveis.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        $salas = Sala::with('agendamentos')
            // Filtra para mostrar apenas salas que ainda não começaram
           // ->where('data_hora', '>', now()->addMinutes(10))
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('tema', 'like', "%{$search}%")
                      ->orWhere('nome_medico', 'like', "%{$search}%");
                });
            })
            ->orderBy('data_hora', 'asc')
            ->get();

        // Opcional: Verifica se o usuário tem um laudo para habilitar botões na view
        $temLaudo = method_exists($user, 'temLaudo') ? $user->temLaudo() : false;
        
        return view('salas', compact('salas', 'temLaudo'));
    }

    /**
     * Exibe o formulário para criar uma nova sala (acessível por médicos).
     */
    public function create()
    {
        return view('criar-salas');
    }

    /**
     * Salva uma nova sala no banco de dados.
     */
    public function store(Request $request)
    {
        $request->validate([
            'tema' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'numero_participantes' => 'required|integer|min:2|max:8',
            'nome_medico' => 'required|string|max:255',
            'laudo' => 'required|in:sim,nao',
        ]);

        $data_hora = $request->data . ' ' . $request->hora;

        Sala::create([
            'tema' => $request->tema,
            'descricao' => $request->descricao,
            'data_hora' => $data_hora,
            'numero_participantes' => $request->numero_participantes,
            'nome_medico' => $request->nome_medico,
            'laudo_obrigatorio' => $request->laudo === 'sim',
            'usuario_id' => auth()->user()->id,
        ]);

        return redirect()->route('salas.index')->with('success', 'Sala criada com sucesso!');
    }

    /**
     * Exibe o formulário para editar uma sala.
     */
    public function edit($id)
    {
        $sala = Sala::findOrFail($id);
        if ($sala->usuario_id !== auth()->id()) {
            abort(403, 'Acesso não autorizado.');
        }
        return view('criar-salas', compact('sala'));
    }

    /**
     * Atualiza uma sala existente.
     */
    public function update(Request $request, $id)
    {
        $sala = Sala::findOrFail($id);
        if ($sala->usuario_id !== auth()->id()) {
            abort(403, 'Acesso não autorizado.');
        }

        $request->validate([
            'tema' => 'required|string|max:255',
            'descricao' => 'nullable|string',
            'data' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'numero_participantes' => 'required|integer|min:2|max:8',
            'nome_medico' => 'required|string|max:255',
            'laudo' => 'required|in:sim,nao',
        ]);
        
        $data_hora = $request->data . ' ' . $request->hora;
        
        $sala->update([
            'tema' => $request->tema,
            'descricao' => $request->descricao,
            'data_hora' => $data_hora,
            'numero_participantes' => $request->numero_participantes,
            'nome_medico' => $request->nome_medico,
            'laudo_obrigatorio' => $request->laudo === 'sim',
        ]);

        return redirect()->route('salas.criadas')->with('success', 'Sala atualizada com sucesso!');
    }

    /**
     * Realiza o agendamento de um usuário em uma sala.
     */
    public function agendar(Request $request, Sala $sala)
    {
        $usuario = Auth::user();

        if ($sala->agendamentos()->count() >= $sala->numero_participantes) {
            return redirect()->route('salas.index')->with('error', 'Esta sala já atingiu o número máximo de participantes.');
        }

        if ($usuario->salasAgendadas()->where('sala_id', $sala->id)->exists()) {
            return redirect()->route('salas.index')->with('error', 'Você já agendou esta sala.');
        }

        DB::beginTransaction();

          
        try {
            if ($sala->laudo_obrigatorio) {
                $request->validate(
                    ['laudo' => 'required|file|mimes:pdf|max:2048'],
                    ['laudo.required' => 'É necessário anexar o laudo em PDF para esta sala.']
                );
                
                $path = $request->file('laudo')->store('laudos', 'public');
                
                LaudoPendente::create([
                    'usuario_id' => $usuario->id,
                    'sala_id' => $sala->id,
                    'condicao' => 'pendente',
                    'caminho_arquivo' => $path,
                ]);
            }

            $usuario->salasAgendadas()->attach($sala->id);
            DB::commit();


            if ($sala->laudo_obrigatorio) {
                return redirect()->route('salas.index')->with('success', 'Laudo enviado para análise. Seu agendamento aguarda aprovação.');
            }
            return redirect()->route('salas.index')->with('success', 'Agendamento realizado com sucesso!');

        } catch (\Exception $e) {
            DB::rollBack();
            // Para depuração: descomente a linha abaixo para ver o erro exato.
           // dd($e->getMessage());
            return redirect()->route('salas.index')->with('error', 'Houve um erro ao realizar o agendamento. Tente novamente.');
        }
    }

    /**
     * Exibe as salas agendadas pelo usuário.
     */
    public function salasAgendadas()
    {
        $salas = auth()->user()->salasAgendadas()->orderBy('data_hora', 'asc')->get();
        return view('salas.agendadas', compact('salas'));
    }

    /**
     * Exibe as salas criadas pelo médico.
     */
    public function minhasSalas()
    {
        $salas = Sala::where('usuario_id', auth()->id())->orderBy('data_hora', 'asc')->get();
        return view('salas-criadas', compact('salas'));
    }
}
