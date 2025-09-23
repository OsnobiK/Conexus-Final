<?php
namespace App\Http\Controllers;

use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class CadastroController extends Controller
{
    public function showRegistrationForm()
    {
        return view('cadastro');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:usuarios'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'cpf' => ['required', 'string', 'max:20', 'unique:usuarios'],
            'telefone' => ['required', 'string', 'max:20'],
        ]);

        Usuario::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password']),
            'role' => 'usuario', // Define a role diretamente
            'cpf' => $validatedData['cpf'],
            'telefone' => $validatedData['telefone'],
        ]);

        return redirect()->route('login')->with('success', 'Cadastro realizado com sucesso!');
    }
}