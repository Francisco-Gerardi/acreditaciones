<?php

namespace App\Imports;

use App\Models\Asistente;
use App\Models\Evento;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class AsistentesImport implements ToCollection, WithHeadingRow
{
    private int $importados = 0;

    private int $duplicados = 0;

    /** @var array<int, string> */
    private array $errores = [];

    /** @var array<int, string> */
    private array $vistos = [];

    public function __construct(private readonly Evento $evento)
    {
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $linea = $index + 2;
            $data = $this->normalizeRow($row->toArray());

            if ($this->emptyRow($data)) {
                continue;
            }

            $validator = Validator::make($data, [
                'nombre' => ['required', 'string', 'max:255'],
                'apellido' => ['required', 'string', 'max:255'],
                'dni' => ['nullable', 'string', 'max:50'],
                'email' => ['nullable', 'email', 'max:255'],
                'telefono' => ['nullable', 'string', 'max:100'],
                'institucion' => ['nullable', 'string', 'max:255'],
                'categoria' => ['nullable', 'string', 'max:255'],
                'estado_pago' => ['nullable', 'in:pendiente,pagado,exento'],
            ]);

            if ($validator->fails()) {
                $this->errores[] = "Fila {$linea}: ".$validator->errors()->first();
                continue;
            }

            if ($this->isDuplicate($data)) {
                $this->duplicados++;
                continue;
            }

            Asistente::create([
                'evento_id' => $this->evento->id,
                'nombre' => $data['nombre'],
                'apellido' => $data['apellido'],
                'dni' => $data['dni'],
                'email' => $data['email'],
                'telefono' => $data['telefono'],
                'institucion' => $data['institucion'],
                'categoria' => $data['categoria'],
                'estado_pago' => $data['estado_pago'] ?: 'pendiente',
            ]);

            $this->markAsSeen($data);
            $this->importados++;
        }
    }

    /** @return array{importados:int,duplicados:int,errores:array<int,string>} */
    public function summary(): array
    {
        return [
            'importados' => $this->importados,
            'duplicados' => $this->duplicados,
            'errores' => $this->errores,
        ];
    }

    /** @param array<string, mixed> $row */
    private function normalizeRow(array $row): array
    {
        return [
            'nombre' => $this->clean($row['nombre'] ?? null),
            'apellido' => $this->clean($row['apellido'] ?? null),
            'dni' => $this->clean($row['dni'] ?? null),
            'email' => Str::lower($this->clean($row['email'] ?? null)),
            'telefono' => $this->clean($row['telefono'] ?? null),
            'institucion' => $this->clean($row['institucion'] ?? null),
            'categoria' => $this->clean($row['categoria'] ?? null),
            'estado_pago' => Str::lower($this->clean($row['estado_pago'] ?? null)),
        ];
    }

    private function clean(mixed $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $value = trim((string) $value);

        return $value === '' ? null : $value;
    }

    /** @param array<string, mixed> $data */
    private function emptyRow(array $data): bool
    {
        return collect($data)->filter()->isEmpty();
    }

    /** @param array<string, mixed> $data */
    private function isDuplicate(array $data): bool
    {
        $keys = $this->keys($data);

        if ($keys !== [] && array_intersect($keys, $this->vistos) !== []) {
            return true;
        }

        if ($keys === []) {
            return false;
        }

        return $this->evento->asistentes()
            ->where(function ($query) use ($data) {
                if ($data['dni']) {
                    $query->orWhere('dni', $data['dni']);
                }

                if ($data['email']) {
                    $query->orWhere('email', $data['email']);
                }
            })
            ->exists();
    }

    /** @param array<string, mixed> $data */
    private function markAsSeen(array $data): void
    {
        $this->vistos = array_values(array_unique([...$this->vistos, ...$this->keys($data)]));
    }

    /** @param array<string, mixed> $data */
    private function keys(array $data): array
    {
        return array_values(array_filter([
            $data['dni'] ? 'dni:'.$data['dni'] : null,
            $data['email'] ? 'email:'.$data['email'] : null,
        ]));
    }
}
