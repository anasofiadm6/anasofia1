<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pedido extends Model
{
    protected $fillable = [
        'cliente_id',
        'fecha',
        'total',
        'estatus',
    ];

    
    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    
    public function Pedidodetalles()
    {
        return $this->hasMany(Pedidodetalles::class);
    }
}
