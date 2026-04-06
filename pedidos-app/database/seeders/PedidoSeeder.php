<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PedidoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(): void
    {
        \App\Models\Pedido::create(['cliente' => 'Juan Perez', 'total' => 150.50, 'estado' => 'pendiente']);
        \App\Models\Pedido::create(['cliente' => 'Maria Lopez', 'total' => 200.00, 'estado' => 'procesado']);
        \App\Models\Pedido::create(['cliente' => 'Carlos Ruiz', 'total' => 320.75, 'estado' => 'enviado']);
    }
}
