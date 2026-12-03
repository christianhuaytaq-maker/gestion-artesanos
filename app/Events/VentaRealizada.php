<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class VentaRealizada implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $mensaje;
    public $totalVentasHoy;

    public function __construct($mensaje, $totalVentasHoy)
    {
        $this->mensaje = $mensaje;
        $this->totalVentasHoy = $totalVentasHoy;
    }

    public function broadcastOn()
    {
        // Usamos el mismo canal 'panel' para que el admin lo escuche
        return new Channel('panel');
    }
}