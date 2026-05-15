<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Asistente extends Model
{
    use HasFactory;

    protected $fillable = [
        'evento_id',
        'nombre',
        'apellido',
        'dni',
        'email',
        'telefono',
        'institucion',
        'categoria',
        'estado_pago',
        'codigo_unico',
        'acreditado',
        'fecha_acreditacion',
        'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'acreditado' => 'boolean',
            'fecha_acreditacion' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Asistente $asistente) {
            if (! $asistente->codigo_unico) {
                $asistente->codigo_unico = (string) Str::uuid();
            }
        });
    }

    public function evento(): BelongsTo
    {
        return $this->belongsTo(Evento::class);
    }

    public function getNombreCompletoAttribute(): string
    {
        return trim("{$this->apellido}, {$this->nombre}", ' ,');
    }
}
