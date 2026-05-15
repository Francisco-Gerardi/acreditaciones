<?php

namespace App\Exports;

use App\Models\Evento;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class AsistentesExport implements FromCollection, ShouldAutoSize, WithHeadings, WithMapping
{
    public function __construct(
        private readonly Evento $evento,
        private readonly string $tipo = 'todos',
    ) {
    }

    public function collection(): Collection
    {
        return $this->evento->asistentes()
            ->when($this->tipo === 'acreditados', fn ($query) => $query->where('acreditado', true))
            ->when($this->tipo === 'no-acreditados', fn ($query) => $query->where('acreditado', false))
            ->orderBy('apellido')
            ->orderBy('nombre')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Evento',
            'Apellido',
            'Nombre',
            'DNI',
            'Email',
            'Telefono',
            'Institucion',
            'Categoria',
            'Estado pago',
            'Acreditado',
            'Fecha acreditacion',
            'Codigo unico',
            'Observaciones',
        ];
    }

    public function map($asistente): array
    {
        return [
            $this->evento->nombre,
            $asistente->apellido,
            $asistente->nombre,
            $asistente->dni,
            $asistente->email,
            $asistente->telefono,
            $asistente->institucion,
            $asistente->categoria,
            $asistente->estado_pago,
            $asistente->acreditado ? 'Si' : 'No',
            $asistente->fecha_acreditacion?->format('d/m/Y H:i'),
            $asistente->codigo_unico,
            $asistente->observaciones,
        ];
    }
}
