<?php

namespace App\Http\Controllers;
namespace App\Http\Controllers;

use App\Models\Pedido;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function actualizarEstado(Request $request, $id)
    {
        // Validar que el estado enviado sea uno de los permitidos en el enum
        $request->validate([
            'estado' => 'required|in:pendiente,procesado,enviado'
        ]);

        $pedido = Pedido::findOrFail($id);
        $pedido->estado = $request->estado;
        $pedido->save();

        return response()->json($pedido);
    }
}
