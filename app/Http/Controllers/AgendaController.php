<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sala;
use Carbon\Carbon;

class AgendaController extends Controller
{
    /**
     * Exibe a página da agenda com as salas da semana atual.
     */
    public function index()
    {
        // Define o início (Segunda) e o fim (Domingo) da semana atual.
        $inicioDaSemana = Carbon::now()->startOfWeek();
        $fimDaSemana = Carbon::now()->endOfWeek();

        // Busca no banco de dados todas as salas que ocorrem nesta semana.
        $salas = Sala::whereBetween('data_hora', [$inicioDaSemana, $fimDaSemana])
                     ->orderBy('data_hora', 'asc')
                     ->get();

        // Retorna a view da agenda e passa as salas encontradas para ela.
        return view('agenda.index', [
            'salas' => $salas,
            'inicioDaSemana' => $inicioDaSemana // Envia a data de início para a view
        ]);
    }
}
