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
        margin-bottom: 30px;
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
    .vagas-count { font-weight: 700; color: #007bff; background-color: #e7f3ff; padding: 3px 8px; border-radius: 5px; margin-left: auto; }
    .card-footer { background-color: #f8f9fa; padding: 20px 25px; border-top: 1px solid #dee2e6; border-bottom-left-radius: 12px; border-bottom-right-radius: 12px; }
    .btn-agendar { width: 100%; font-weight: 600; }
    .btn-agendar.lotado { background-color: #6c757d; cursor: not-allowed; }
    .laudo-upload { margin-top: 15px; }
    .laudo-upload label { font-weight: 500; font-size: 0.9rem; }
    .laudo-upload input { margin-top: 5px; }
</style>
@endpush

@section('content')
<div class="container py-5">
    <div class="page-header">
        <h1>Salas Disponíveis</h1>
        <p>Encontre um grupo e agende sua participação.</p>
    </div>

    {{-- Exibe mensagens de sucesso ou erro --}}
    @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if(session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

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
                        <p class="card-info">
                            <i class="bi bi-people-fill"></i> Vagas:
                            <span class="vagas-count">{{ $sala->agendamentos->count() }} / {{ $sala->numero_participantes }}</span>
                        </p>
                    </div>
                    <div class="card-footer">
                        {{-- A CORREÇÃO PRINCIPAL ESTÁ AQUI: enctype é essencial para uploads --}}
                        <form action="{{ route('salas.agendar', $sala->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            
                            {{-- Se a sala exigir laudo, mostra o campo de upload --}}
                            @if ($sala->laudo_obrigatorio)
                                <div class="laudo-upload mb-3">
                                    <label for="laudo-{{ $sala->id }}" class="form-label">Anexar Laudo (PDF):</label>
                                    <input class="form-control" type="file" name="laudo" id="laudo-{{ $sala->id }}" required>
                                </div>
                            @endif

                            {{-- Lógica para desabilitar o botão --}}
                            @if ($sala->agendamentos->contains(Auth::user()))
                                <button type="button" class="btn btn-success btn-lg btn-agendar" disabled>Você já agendou</button>
                            @elseif ($sala->agendamentos->count() >= $sala->numero_participantes)
                                <button type="button" class="btn btn-secondary btn-lg btn-agendar lotado" disabled>Sala Cheia</button>
                            @else
                                <button type="submit" class="btn btn-primary btn-lg btn-agendar">Agendar Sala</button>
                            @endif
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <p>Nenhuma sala disponível no momento.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection