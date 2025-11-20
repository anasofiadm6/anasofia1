<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoDetalle extends Model
{
    protected $fillable = ['pedido_id','producto_id','nombre','cantidad','subtotal'];

    // Un pedidoDetalle pertenece a un pedido
    public function pedido()
    {
        return $this->belongTo(Pedido::class);
    }

    // Un Producto pertenece a un pedidoDetalle
    public function Producto()
    {
        return $this->belongTo(Producto::class);
    }
}
