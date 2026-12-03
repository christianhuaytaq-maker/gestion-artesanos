<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ArtesanoCreado implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $nuevoTotal;
    public $nombreCompleto;
    public $especialidad;

    public function __construct($nuevoTotal, $nombreCompleto = 'Desconocido', $especialidad = 'Nuevo Artesano')
    {
        $this->nuevoTotal = $nuevoTotal;
        $this->nombreCompleto = $nombreCompleto;
        $this->especialidad = $especialidad;
    }

    public function broadcastOn()
    {
        return new Channel('panel');
    }
}