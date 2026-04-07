<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Pqrs;

class PqrsSeeder extends Seeder
{
    public function run(): void
    {
        Pqrs::create([
            'nombres'      => 'Carlos',
            'apellidos'    => 'Mendoza',
            'correo'       => 'carlos.mendoza@gmail.com',
            'rol'          => 'Cliente',
            'tipo_pqrs'    => 'Felicitacion',
            'comentario'   => 'El espresso vikingo es simplemente espectacular. Nunca había tomado un café tan bien balanceado. Volveré muchas veces.',
            'estado'       => 'resuelto',
            'ip_remitente' => '192.168.1.10',
        ]);

        Pqrs::create([
            'nombres'      => 'Laura',
            'apellidos'    => 'Ríos',
            'correo'       => 'lauradr@outlook.com',
            'rol'          => 'Socio',
            'tipo_pqrs'    => 'Recomendacion',
            'comentario'   => 'Sería excelente si pudieran implementar un sistema de puntos o membresía para clientes frecuentes. Creo que aumentaría la fidelización.',
            'estado'       => 'en_revision',
            'ip_remitente' => '10.0.0.25',
        ]);

        Pqrs::create([
            'nombres'      => 'Andrés',
            'apellidos'    => 'Torres',
            'correo'       => 'andres.t@empresa.co',
            'rol'          => 'Empleado',
            'tipo_pqrs'    => 'Queja',
            'comentario'   => 'Tuve un inconveniente con el pedido, me entregaron el latte frío en lugar del caliente. El personal fue amable al corregirlo pero tomó tiempo.',
            'estado'       => 'resuelto',
            'ip_remitente' => '172.16.0.5',
        ]);

        Pqrs::create([
            'nombres'      => 'Valentina',
            'apellidos'    => 'Herrera',
            'correo'       => 'vale.herrera@correo.co',
            'rol'          => 'Cliente',
            'tipo_pqrs'    => 'Recomendacion',
            'comentario'   => 'Me encantaría que incluyeran más opciones de leches vegetales como la de avena y la de coco. El matcha latte es delicioso, me gustaría más variedad.',
            'estado'       => 'pendiente',
            'ip_remitente' => '192.168.0.44',
        ]);
    }
}