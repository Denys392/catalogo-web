<?php

namespace App\Controllers;

use Config\WhatsApp as WhatsAppConfig;

class Nosotros extends BaseController
{
    protected $whatsappConfig;

    public function __construct()
    {
        $this->whatsappConfig = new WhatsAppConfig();
        helper('whatsapp');
    }

    public function index()
    {
        $data = [
            'title' => 'Nosotros - Novias con Amor',
            'direccion' => $this->whatsappConfig->direccion,
            'referencia' => $this->whatsappConfig->referencia,
            'link_maps' => $this->whatsappConfig->linkMaps,
            'correo' => $this->whatsappConfig->correo,
            'nombre_tienda' => $this->whatsappConfig->nombreTienda
        ];
        
        return view('nosotros/index', $data);
    }

}