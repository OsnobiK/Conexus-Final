<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Laudo Médico - {{ $dados['nome'] }}</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; line-height: 1.6; color: #333; }
        .header { text-align: center; margin-bottom: 40px; border-bottom: 2px solid #333; padding-bottom: 10px; }
        .header h1 { margin: 0; color: #333; }
        .section { margin-bottom: 25px; }
        .section h2 { margin-top: 0; border-bottom: 1px solid #ccc; padding-bottom: 5px; font-size: 1.2em; color: #444;}
        .details p { margin: 5px 0; background-color: #f9f9f9; padding: 8px; border-radius: 4px; }
        .details strong { display: inline-block; width: 160px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>Laudo Médico</h1>
    </div>

    <div class="section">
        <h2>Dados do Paciente</h2>
        <div class="details">
            <p><strong>Nome Completo:</strong> {{ $dados['nome'] }}</p>
            <p><strong>Data de Nascimento:</strong> {{ \Carbon\Carbon::parse($dados['data-nascimento'])->format('d/m/Y') }}</p>
            <p><strong>RG:</strong> {{ $dados['rg'] }}</p>
            <p><strong>CPF:</strong> {{ $dados['cpf'] }}</p>
        </div>
    </div>

    <div class="section">
        <h2>Informações Médicas</h2>
        <div class="details">
            <p><strong>Médico Responsável:</strong> {{ $dados['medico'] }}</p>
            <p><strong>CRM:</strong> {{ $dados['crm'] }}</p>
            <p><strong>Especialidade:</strong> {{ $dados['especialidade'] }}</p>
        </div>
    </div>

    <div class="section">
        <h2>Detalhes e Diagnóstico</h2>
        <div class="details">
            <h3>Detalhes Clínicos</h3>
            <p>{{ $dados['detalhes'] }}</p>
            <hr>
            <h3>Diagnóstico Principal</h3>
            <p><strong>{{ $dados['diagnostico'] }}</strong></p>
        </div>
    </div>

</body>
</html>