@extends('layouts.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">
                    <h1>Meus Laudos Cadastrados</h1>
                </div>
                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th>Paciente</th>
                                    <th>Médico</th>
                                    <th>Diagnóstico</th>
                                    <th>Data de Criação</th>
                                    <th>Ações</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($laudos as $laudo)
                                    <tr>
                                        <td>{{ $laudo->nome }}</td>
                                        <td>{{ $laudo->medico }}</td>
                                        <td>{{ $laudo->diagnostico }}</td>
                                        <td>{{ $laudo->created_at->format('d/m/Y H:i') }}</td>
                                        <td>
                                            <a href="{{ Storage::url($laudo->arquivo_pdf) }}" target="_blank" class="btn btn-primary btn-sm">
    <i class="bi bi-eye-fill"></i> Ver PDF </a>
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Você ainda não cadastrou nenhum laudo.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection