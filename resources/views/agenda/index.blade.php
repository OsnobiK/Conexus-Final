@extends('layouts.app')

@section('title', 'Agenda da Semana')

@push('styles')
<style>
    :root {
        --bg: #f4f7fb;
        --card: #ffffff;
        --muted: #6b7280;
        --accent: #6c5ce7;
        --accent-2: #00b894;
        --danger: #ff7675;
        --slot-border: rgba(15, 23, 42, 0.08);
        --shadow: 0 6px 18px rgba(12, 20, 55, 0.06);
        --radius: 16px;
    }
    * { box-sizing: border-box; }

    /* Ajustes para o layout principal do Laravel */
    #app > main {
        background: linear-gradient(180deg, var(--bg), #eef2f7);
        padding: 24px;
        display: flex;
        flex-direction: column;
        gap: 16px;
    }
    
    /* ... (O resto do seu CSS para .page-header, .calendar-wrap, etc. continua o mesmo) ... */
    .page-header { display: flex; align-items: center; justify-content: space-between; gap: 12px; flex-wrap: wrap; }
    .header-title h1 { margin: 0; font-size: 2rem; font-weight: 700; color: #0f172a; }
    .header-title .lead { margin: 0; color: var(--muted); font-size: 1rem; }
    .controls { display: flex; gap: 8px; align-items: center; }
    .btn { background: var(--card); border: 1px solid var(--slot-border); padding: 8px 16px; border-radius: 10px; cursor: pointer; box-shadow: var(--shadow); font-weight: 600; font-size: 0.9rem; }
    .btn.primary { background: var(--accent); color: white; border-color: var(--accent); }
    .calendar-wrap { background: var(--card); border-radius: var(--radius); padding: 20px; box-shadow: var(--shadow); display: flex; flex-direction: column; gap: 12px; min-height: 700px; width: 100%; flex-grow: 1; }
    .calendar { display: grid; grid-template-columns: 60px repeat(7, 1fr); flex-grow: 1; min-height: 0; }
    .times { border-right: 1px solid var(--slot-border); padding-top: 40px; }
    .times .time { height: 60px; padding: 0 8px; font-size: 12px; color: var(--muted); text-align: right; }
    .calendar-header { display: grid; grid-template-columns: 60px repeat(7, 1fr); }
    .day-header { display: flex; flex-direction: column; align-items: center; justify-content: center; padding: 8px; font-weight: 600; font-size: 0.9rem; border-bottom: 1px solid var(--slot-border); }
    .day-header .day-name { font-size: 0.8rem; text-transform: uppercase; color: var(--muted); }
    .day-header .day-number { font-size: 1.2rem; }
    .day-column { border-right: 1px solid var(--slot-border); position: relative; }
    .day-column:last-child { border-right: none; }
    .slots { display: grid; grid-auto-rows: 60px; }
    .slot { border-bottom: 1px solid var(--slot-border); }

    /* Estilos dos Eventos (Salas) */
    .event {
        position: absolute;
        left: 8px; right: 8px;
        padding: 8px 10px;
        border-radius: 8px;
        background: var(--accent);
        color: white;
        font-weight: 600;
        box-shadow: 0 8px 20px rgba(12, 20, 55, 0.12);
        display: flex;
        flex-direction: column;
        gap: 4px;
        font-size: 13px;
        line-height: 1.2;
        transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, filter 0.2s ease;
        text-decoration: none;
    }
    .event:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 25px rgba(12, 20, 55, 0.18);
    }

    /* 👇 NOVO CSS PARA EVENTOS DESABILITADOS 👇 */
    .event.disabled {
        background: var(--muted);
        cursor: not-allowed;
        filter: grayscale(50%);
        opacity: 0.7;
    }
    .event.disabled:hover {
        transform: none; /* Remove o efeito de levantar */
        box-shadow: 0 8px 20px rgba(12, 20, 55, 0.12); /* Mantém a sombra padrão */
    }

    .event.chat { background: var(--accent-2); }
    .event .meta { font-size: 11px; opacity: 0.9; }

    /* Media queries para responsividade */
    @media (max-width: 920px) { /* ... (sem alterações aqui) ... */ }
    @media (max-width: 768px) { /* ... (sem alterações aqui) ... */ }
</style>
@endpush

@section('content')
<div class="page-header">
    <div class="header-title">
        <h1>Agenda da Semana</h1>
        <p class="lead">{{ $inicioDaSemana->format('d M') }} - {{ $inicioDaSemana->copy()->addDays(6)->format('d M, Y') }}</p>
    </div>

    <div class="controls">
        <button class="btn" id="prev">◀ Semana Anterior</button>
        <button class="btn primary" id="today">Hoje</button>
        <button class="btn" id="next">Próxima Semana ▶</button>
    </div>
</div>

<main>
    <section class="calendar-wrap" role="application" aria-label="Agenda semanal">
        
        <div class="calendar-header">
            <div></div> <!-- Canto vazio acima das horas -->
            @for ($i = 0; $i < 7; $i++)
                @php $currentDay = $inicioDaSemana->copy()->addDays($i); @endphp
                <div class="day-header">
                    <span class="day-name">{{ $currentDay->translatedFormat('D') }}</span>
                    <span class="day-number">{{ $currentDay->format('d') }}</span>
                </div>
            @endfor
        </div>

        <div class="calendar" aria-hidden="false">
            <aside class="times" aria-hidden>
                @for ($hour = 8; $hour <= 20; $hour++)
                    <div class="time">{{ sprintf('%02d', $hour) }}:00</div>
                @endfor
            </aside>

            @for ($day = 1; $day <= 7; $day++)
                @php $currentDay = $inicioDaSemana->copy()->addDays($day - 1); @endphp
                <div class="day-column" id="day-{{ $day }}" data-day-header="{{ $currentDay->translatedFormat('l, d M') }}">
                    <div class="slots">
                        @for ($hour = 8; $hour <= 20; $hour++)
                            <div class="slot"></div>
                        @endfor
                    </div>

                    {{-- 👇 LÓGICA DE EXIBIÇÃO DO EVENTO ATUALIZADA 👇 --}}
                    @foreach ($salas as $sala)
                        @if ($sala->data_hora->dayOfWeekIso == $day)
                            @php
                                // Calcula a posição e altura do evento
                                $startHour = $sala->data_hora->hour + ($sala->data_hora->minute / 60);
                                $topPosition = ($startHour - 8) * 60; // 60px por hora
                                $durationHours = 1; // Assumindo 1h de duração
                                $height = $durationHours * 60;

                                // Lógica para verificar se a sala está ativa (15 min antes até 1h depois)
                                $agora = now();
                                $inicioJanela = $sala->data_hora->copy()->subMinutes(15);
                                $fimJanela = $sala->data_hora->copy()->addHour();
                                $salaAtiva = $agora->between($inicioJanela, $fimJanela);
                            @endphp
                            
                            @if ($salaAtiva)
                                {{-- Se a sala está ativa, renderiza como um link clicável --}}
                                <a href="{{ route('salas.chat.index', ['tema' => $sala->tema]) }}" 
                                   class="event chat" 
                                   style="top: {{ $topPosition }}px; height: {{ $height - 4 }}px;" 
                                   aria-label="{{ $sala->tema }} com {{ $sala->nome_medico }} das {{ $sala->data_hora->format('H:i') }} às {{ $sala->data_hora->copy()->addHour()->format('H:i') }}">
                                    
                                    <div>{{ $sala->tema }}</div>
                                    <div class="meta">{{ $sala->data_hora->format('H:i') }} · {{ $sala->nome_medico }}</div>
                                </a>
                            @else
                                {{-- Se a sala NÃO está ativa, renderiza como um div não-clicável e desabilitado --}}
                                <div class="event chat disabled" 
                                     style="top: {{ $topPosition }}px; height: {{ $height - 4 }}px;" 
                                     aria-label="Sala indisponível: {{ $sala->tema }} com {{ $sala->nome_medico }} às {{ $sala->data_hora->format('H:i') }}">
                                    
                                    <div>{{ $sala->tema }}</div>
                                    <div class="meta">{{ $sala->data_hora->format('H:i') }} · {{ $sala->nome_medico }}</div>
                                </div>
                            @endif
                        @endif
                    @endforeach
                </div>
            @endfor
        </div>
    </section>
</main>
@endsection

@push('scripts')
{{-- Seu script de navegação continua o mesmo --}}
<script>
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('prev').addEventListener('click', () => {
            alert('Funcionalidade de navegação para a semana anterior a ser implementada no backend.');
        });
        document.getElementById('next').addEventListener('click', () => {
            alert('Funcionalidade de navegação para a próxima semana a ser implementada no backend.');
        });
        document.getElementById('today').addEventListener('click', () => {
            window.location.href = "{{ route('agenda.index') }}";
        });
    });
</script>
@endpush

