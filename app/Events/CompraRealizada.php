<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CompraRealizada implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $cliente;
    public $productos;
    public $total;

    public function __construct($cliente, $productos, $total)
    {
        $this->cliente = $cliente;
        $this->productos = $productos;
        $this->total = $total;
    }

    public function broadcastOn()
    {
        return new Channel('panel');
    }

    // ESTA LÍNEA ES VITAL
    public function broadcastAs()
    {
        return 'CompraRealizada';
    }
}