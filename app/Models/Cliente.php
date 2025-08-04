<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    protected $fillable = [
        'nombre',
        'correo',
        'telefono',
        'direccion',
        'estado',
        'fecha_registro',
        'fecha_modificacion'
    ];

    protected $casts = [
        'fecha_registro' => 'date',
        'fecha_modificacion' => 'date',
    ];

    // Estados disponibles
    const ESTADO_ACTIVO = 'Activo';
    const ESTADO_INACTIVO = 'Inactivo';

    public static function getEstados()
    {
        return [
            self::ESTADO_ACTIVO,
            self::ESTADO_INACTIVO
        ];
    }

    // Reglas de validación
    public static function rules($clienteId = null)
    {
        return [
            'nombre' => 'required|string|max:100',
            'correo' => [
                'required',
                'email',
                'max:50',
                Rule::unique('clientes', 'correo')->ignore($clienteId)
            ],
            'telefono' => 'required|string|max:20',
            'direccion' => 'required|string|max:200',
            'estado' => 'required|in:' . implode(',', self::getEstados())
        ];
    }

    // Scope para clientes activos
    public function scopeActivos($query)
    {
        return $query->where('estado', self::ESTADO_ACTIVO);
    }

    // Mutator para formatear teléfono
    public function setTelefonoAttribute($value)
    {
        // Limpiar y formatear teléfono
        $telefono = preg_replace('/[^0-9]/', '', $value);
        $this->attributes['telefono'] = $telefono;
    }

    // Accessor para formatear teléfono
    public function getTelefonoFormateadoAttribute()
    {
        $telefono = $this->telefono;
        if (strlen($telefono) == 10) {
            return '(' . substr($telefono, 0, 3) . ') ' . substr($telefono, 3, 3) . '-' . substr($telefono, 6);
        }
        return $telefono;
    }
} 