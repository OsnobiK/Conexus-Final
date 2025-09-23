<?php
namespace App\Http\Controllers;

use App\Models\Sala;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ChatController extends Controller
{
    public function index($tema)
    {
        $sala = Sala::where('tema', 'like', str_replace('-', ' ', $tema))->firstOrFail();
        $criador = $sala->criador;

        $videoMap = [
            'ansiedade' => asset('videos/ansiedade.mp4'),
            'depressao' => asset('videos/depressao.mp4'),
            'vicios' => asset('videos/vicios.mp4'),
            'autocuidado' => asset('videos/autocuidado.mp4'),
            'default' => asset('videos/intro.mp4'),
        ];
        
        $temaSlug = Str::slug($sala->tema);
        $videoSrc = $videoMap[$temaSlug] ?? $videoMap['default'];
        
        $usuarioLogado = Auth::user();

        return view('chat', [
            'tituloTema' => $sala->tema,
            'tema' => $temaSlug,
            'videoSrc' => $videoSrc,
            'userName' => $usuarioLogado->name,
            'userProfileImage' => $usuarioLogado->profile_image,
            'criador' => $criador,
        ]);
    }
}