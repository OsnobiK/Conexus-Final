<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CadastroController;
use App\Http\Controllers\LaudoController;
use App\Http\Controllers\MedicoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\LaudoPendenteController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\AgendaController;

/*
|--------------------------------------------------------------------------
| Rotas Públicas
|--------------------------------------------------------------------------
*/

Route::get('/', function () { return view('home'); })->name('home');
Route::get('/cadastro', [CadastroController::class, 'showRegistrationForm'])->name('cadastro.create');
Route::post('/cadastro', [CadastroController::class, 'store'])->name('cadastro.store');
Route::get('/cadastromedico', [MedicoController::class, 'create'])->name('cadastromedico.create');
Route::post('/cadastromedico', [MedicoController::class, 'store'])->name('cadastromedico.store');
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/recuperacao', fn() => view('recuperacao'))->name('recuperacao');
Route::get('/redefinicao', fn() => view('redefinicao'))->name('redefinicao');
Route::view('/sobre', 'sobre')->name('sobre');
Route::view('/termos-de-servico', 'termos-de-servico')->name('termos');
Route::view('/escolha', 'escolha')->name('escolha');
Route::view('/abordagem', 'abordagem')->name('abordagem');

/*
|--------------------------------------------------------------------------
| Rotas Protegidas (Requerem Autenticação)
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {
    
    Route::get('/area-user', function () { return view('area-user'); })->name('area-user');

    // --- ROTA DA AGENDA (Acessível por todos os usuários logados) ---
    // 👇 CORREÇÃO 1: Movida para fora do grupo de médico e aponta para o Controller correto 👇
    Route::get('/agenda', [AgendaController::class, 'index'])->name('agenda.index');

    // --- ROTAS DE PERFIL ---
    Route::get('/perfil', [ProfileController::class, 'show'])->name('perfil.show');
    Route::get('/perfil/editar', [ProfileController::class, 'edit'])->name('perfil.edit');
    Route::patch('/perfil/editar', [ProfileController::class, 'update'])->name('perfil.update');

    // --- GRUPO DE ROTAS PARA SALAS ---
    Route::prefix('salas')->name('salas.')->group(function () {
        Route::get('/', [SalaController::class, 'index'])->name('index');
        Route::post('/{sala}/agendar', [SalaController::class, 'agendar'])->name('agendar');
        Route::get('/agendadas', [SalaController::class, 'salasAgendadas'])->name('agendadas');
        Route::get('/chat/{tema}', [ChatController::class, 'index'])->name('chat.index');
        
        // Rotas que SÓ MÉDICOS podem acessar
        Route::middleware('role:medico')->group(function () {
            Route::get('/criar', [SalaController::class, 'create'])->name('create');
            Route::post('/', [SalaController::class, 'store'])->name('store');
            Route::get('/criadas', [SalaController::class, 'minhasSalas'])->name('criadas');
            Route::get('/{id}/editar', [SalaController::class, 'edit'])->name('edit');
            Route::put('/{id}', [SalaController::class, 'update'])->name('update');
        });
    });

    // --- ROTAS DE LAUDOS (Paciente) ---
    Route::get('/cadastrar-laudo', [LaudoController::class, 'create'])->name('laudo.create');
    Route::post('/laudos', [LaudoController::class, 'store'])->name('laudo.store');
    Route::get('/meus-laudos', [LaudoController::class, 'index'])->name('laudos.index');
    
    // --- ROTAS DE GESTÃO DE LAUDOS PENDENTES (Médico) ---
    Route::middleware('role:medico')->prefix('laudos-pendentes')->name('laudo.pendente.')->group(function () {
        Route::get('/', [LaudoPendenteController::class, 'index'])->name('index');
        Route::post('/{id}/aprovar', [LaudoPendenteController::class, 'approve'])->name('approve');
        Route::post('/{id}/rejeitar', [LaudoPendenteController::class, 'reject'])->name('reject');
    });
});