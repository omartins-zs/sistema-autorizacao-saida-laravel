<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Relatório de Saídas</title>
    <style>
        body { font-family: 'Helvetica', 'Arial', sans-serif; font-size: 12px; color: #333; }
        h1 { font-size: 18px; margin-bottom: 5px; color: #4c1d95; }
        p { font-size: 11px; color: #666; margin-top: 0; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; font-size: 10px; }
        th { background-color: #f3f4f6; font-weight: bold; text-transform: uppercase; }
        .text-center { text-align: center; }
        .footer { margin-top: 30px; font-size: 10px; color: #999; text-align: right; }
    </style>
</head>
<body>
    <h1>Relatório de Autorização de Saídas</h1>
    <p>Período: {{ $parametros['data_inicio'] ?? 'N/A' }} a {{ $parametros['data_fim'] ?? 'N/A' }}</p>

    <table>
        <thead>
            <tr>
                <th>RE</th>
                <th>Nome</th>
                <th>Depto</th>
                <th>Tipo</th>
                <th>Retorno</th>
                <th>Hora Saída</th>
                <th>Hora Retorno</th>
            </tr>
        </thead>
        <tbody>
            @forelse($saidas as $saida)
                <tr>
                    <td>{{ $saida->re }}</td>
                    <td>{{ $saida->nome }}</td>
                    <td>{{ $saida->departamento ? $saida->departamento->descricao : '-' }}</td>
                    <td>{{ $saida->tipo_saida == 1 ? 'A serviço' : 'Particular' }}</td>
                    <td class="text-center">{{ $saida->saida_retorno == 1 ? 'Sim' : 'Não' }}</td>
                    <td>{{ $saida->hora_saida ? $saida->hora_saida->format('d/m/Y H:i') : '-' }}</td>
                    <td>{{ $saida->hora_retorno ? $saida->hora_retorno->format('d/m/Y H:i') : '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">Nenhum registro encontrado no período.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Relatório gerado em: {{ \Carbon\Carbon::now()->format('d/m/Y H:i:s') }}
    </div>
</body>
</html>
