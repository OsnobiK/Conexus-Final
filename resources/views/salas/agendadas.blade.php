@extends('layouts.app')

@push('styles')
<style>
    .page-header { text-align: center; margin-bottom: 40px; }
    .page-header h1 { font-weight: 700; color: #2c3e50; }
    .page-header p { color: #7f8c8d; font-size: 1.1rem; }
    .sala-card {
        background-color: #ffffff;
        border-radius: 12px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        margin-bottom: 25px;
        display: flex;
        flex-direction: column;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .sala-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
    .card-content { padding: 25px; flex-grow: 1; }
    .card-tema { display: inline-block; background-color: #e0f7fa; color: #00796b; padding: 5px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; margin-bottom: 15px; text-transform: uppercase; }
    .card-title { font-size: 1.5rem; font-weight: 600; margin-bottom: 10px; color: #34495e; }
    .card-info { color: #7f8c8d; margin-bottom: 8px; display: flex; align-items: center; }
    .card-info i { margin-right: 10px; font-size: 1.1rem; width: 20px; text-align: center; }
    .card-footer { background-color: #f8f9fa; padding: 20px 25px; border-top: 1px solid #dee2e6; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px; }
    .btn-entrar { display: block; width: 100%; text-align: center; }
    .empty-state { text-align: center; padding: 50px; background-color: #fff; border-radius: 12px; box-shadow: 0 8px 25px rgba(0,0,0,0.08); }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="page-header">
        @auth
                @if(Auth::user()->role === 'usuario')
                    <h1>Minhas Salas Agendadas</h1>
        <p>Acesse aqui as sessões que você reservou.</p>
                @endif
                @if(Auth::user()->role === 'medico')
                     <h1>Minhas Salas Agendadas</h1>
        <p>Acesse aqui as sessões que você reservou.</p>
                @endif
                @endauth
        
    </div>

    <div class="row">
        @forelse ($salas as $sala)
            <div class="col-md-6 col-lg-4">
                <div class="sala-card">
                    <div class="card-content">
                        <span class="card-tema">{{ $sala->tema }}</span>
                        <h3 class="card-title">{{ $sala->titulo }}</h3>
                        <p class="card-info"><i class="bi bi-person-fill"></i> Dr(a). {{ $sala->nome_medico }}</p>
                        <p class="card-info"><i class="bi bi-calendar-event"></i> {{ $sala->data_hora->format('d/m/Y') }}</p>
                        <p class="card-info"><i class="bi bi-clock"></i> {{ $sala->data_hora->format('H:i') }}</p>
                    </div>
                    <div class="card-footer">
                        {{-- Lógica para liberar o botão perto do horário --}}
                        @if (now()->addMinutes(15)->gte($sala->data_hora) && now()->lt($sala->data_hora->addHours(1)))
                            {{-- Botão aparece 15 min antes e some 1h depois --}}
                            <a href="{{ route('salas.chat.index', ['tema' => $sala->tema]) }}" class="btn btn-primary btn-lg btn-entrar">
                                <i class="bi bi-box-arrow-in-right"></i> Entrar na Sala
                            </a>
                        @else
                            <button class="btn btn-secondary btn-lg btn-entrar" disabled>
                                <i class="bi bi-hourglass-split"></i> Aguardando Horário
                            </button>
                            <small class="d-block text-center mt-2 text-muted">Acesso libera 15min antes.</small>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="empty-state">
                    <h3>Nenhuma sala agendada</h3>
                    <p>Você ainda não agendou nenhuma sessão.</p>
                    <a href="{{ route('salas.index') }}" class="btn btn-primary mt-3">Explorar Salas Disponíveis</a>
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection