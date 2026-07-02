<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class SaidasExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $saidas;

    public function __construct($saidas)
    {
        $this->saidas = $saidas;
    }

    public function collection()
    {
        return $this->saidas;
    }

    public function headings(): array
    {
        return [
            'ID',
            'RE',
            'Nome',
            'Departamento',
            'Tipo',
            'Com Retorno',
            'Autorizador (RE)',
            'Nome Autorizador',
            'Observação',
            'Hora Saída',
            'Hora Retorno',
            'Data Criação'
        ];
    }

    public function map($saida): array
    {
        return [
            $saida->id_controle_saida,
            $saida->re,
            $saida->nome,
            $saida->departamento ? $saida->departamento->descricao : 'N/A',
            $saida->tipo_saida == 1 ? 'A serviço' : 'Particular',
            $saida->saida_retorno == 1 ? 'Sim' : 'Não',
            $saida->re_autorizador,
            $saida->nome_autorizador,
            $saida->obs,
            $saida->hora_saida ? $saida->hora_saida->format('d/m/Y H:i:s') : '',
            $saida->hora_retorno ? $saida->hora_retorno->format('d/m/Y H:i:s') : '',
            $saida->created_at ? $saida->created_at->format('d/m/Y H:i:s') : ''
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']], 'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF8B5CF6']]],
        ];
    }
}
