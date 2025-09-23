<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Medico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;

class MedicoController extends Controller
{
    public function create()
    {
        return view('cadastromedico');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:usuarios'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'cpf' => ['required', 'string', 'max:20', 'unique:usuarios'],
            'telefone' => ['required', 'string', 'max:20'],
            'crm' => ['required', 'string', 'max:20', 'unique:medicos'],
            'especialidade' => ['required', 'string', 'max:120'],
        ]);

        DB::beginTransaction();
        try {
            // 1. Cria a entrada na tabela 'usuarios'
            $usuario = Usuario::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'role' => 'medico', // Define a role como médico
                'cpf' => $validatedData['cpf'],
                'telefone' => $validatedData['telefone'],
            ]);

            // 2. Cria a entrada na tabela 'medicos' usando o ID do usuário criado
            $usuario->medico()->create([
                'crm' => $validatedData['crm'],
                'especialidade' => $validatedData['especialidade'],
            ]);

            DB::commit(); // Se tudo deu certo, confirma as operações

        } catch (Exception $e) {
            DB::rollBack(); // Se algo deu errado, desfaz tudo
            return back()->with('error', 'Ocorreu um erro durante o cadastro. Tente novamente.')->withInput();
        }

        return redirect()->route('login')->with('success', 'Cadastro de médico realizado com sucesso!');
    }
}