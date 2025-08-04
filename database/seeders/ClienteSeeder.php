<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cliente;

class ClienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $clientes = [
            [
                'nombre' => 'Luis Palacios',
                'correo' => 'luis.palacios@email.com',
                'telefono' => '93908587',
                'direccion' => 'Colonia San Sebastian, San Pedro Sula, Honduras',
                'estado' => 'Activo',
                'fecha_registro' => now(),
            ],
            [
                'nombre' => 'María García',
                'correo' => 'maria.garcia@email.com',
                'telefono' => '98574865',
                'direccion' => 'Choloma, Cortés, Honduras',
                'estado' => 'Activo',
                'fecha_registro' => now(),
            ],
            [
                'nombre' => 'Carlos López',
                'correo' => 'carlos.lopez@email.com',
                'telefono' => '33256894',
                'direccion' => 'Villanueva, Cortés, Honduras',
                'estado' => 'Activo',
                'fecha_registro' => now(),
            ],
            [
                'nombre' => 'Ana Rodríguez',
                'correo' => 'ana.rodriguez@email.com',
                'telefono' => '88596523',
                'direccion' => 'La Lima, Cortés, Honduras',
                'estado' => 'Inactivo',
                'fecha_registro' => now(),
            ],
            [
                'nombre' => 'Luis Martínez',
                'correo' => 'luis.martinez@email.com',
                'telefono' => '98568542',
                'direccion' => 'Puerto Cortés, Cortés, Honduras',
                'estado' => 'Activo',
                'fecha_registro' => now(),
            ],
        ];

        foreach ($clientes as $cliente) {
            Cliente::create($cliente);
        }
    }
}
