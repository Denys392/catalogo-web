<?php

namespace App\Controllers;

use App\Models\VestidoModel;
use App\Models\CategoriaModel;
use App\Models\VestidoColorModel;
use App\Models\ImagenModel;
use Config\WhatsApp as WhatsAppConfig;

class Home extends BaseController
{

    public function __construct()
    {
        helper('whatsapp');
    }

    public function index()
    {
        $vestidoModel = new VestidoModel();
        $categoriaModel = new CategoriaModel();
        $vestidoColorModel = new VestidoColorModel();
        $imagenModel = new ImagenModel();
        $whatsappConfig = new WhatsAppConfig();

        $categorias = $categoriaModel->findAll();

        $vestidosNuevos = $vestidoModel
            ->where('estado', 1)
            ->orderBy('created_at', 'DESC')
            ->limit(6)
            ->findAll();

        $vestidosDestacados = $vestidoModel
            ->where('estado', 1)
            ->orderBy('id', 'ASC')
            ->limit(6)
            ->findAll();

        $vestidosNuevos = $this->procesarImagenesVestidos($vestidosNuevos, $vestidoColorModel, $imagenModel);
        $vestidosDestacados = $this->procesarImagenesVestidos($vestidosDestacados, $vestidoColorModel, $imagenModel);

        $vestidosGaleria = $vestidoModel
            ->where('estado', 1)
            ->orderBy('created_at', 'DESC')
            ->limit(6)
            ->findAll();
        
        $imagenesGaleria = [];
        foreach ($vestidosGaleria as $vestido) {
            $vestidoColor = $vestidoColorModel->where('vestido_id', $vestido['id'])->first();
            if ($vestidoColor) {
                $imagen = $imagenModel->where('vestido_color_id', $vestidoColor['id'])->first();
                if ($imagen) {
                    $imagenesGaleria[] = [
                        'ruta' => $imagen['ruta'],
                        'nombre' => $vestido['nombre']
                    ];
                }
            }
        }

        $data = [
            'title' => 'Inicio - Tienda de Novias',
            'categorias' => $categorias,
            'vestidosNuevos' => $vestidosNuevos,
            'vestidosDestacados' => $vestidosDestacados,
            'imagenesGaleria' => $imagenesGaleria,
            'whatsapp_numero' => $whatsappConfig->numeroTienda,
            'whatsapp_nombre' => $whatsappConfig->nombreTienda,
            'direccion' => $whatsappConfig->direccion,
            'referencia' => $whatsappConfig->referencia,
            'link_maps' => $whatsappConfig->linkMaps,
            'correo' => $whatsappConfig->correo
        ];

        return view('home/index', $data);
    }

    /**
     * Procesar vestidos para obtener su imagen de portada
     */
    private function procesarImagenesVestidos($vestidos, $vestidoColorModel, $imagenModel)
    {
        $resultado = [];
        
        foreach ($vestidos as $vestido) {
            // Usar la imagen de portada del vestido si existe
            if (!empty($vestido['imagen_portada_vestido'])) {
                $vestido['imagen'] = $vestido['imagen_portada_vestido'];
            } else {
                // Fallback: buscar primera imagen de un color si no hay portada
                $vestidoColor = $vestidoColorModel->where('vestido_id', $vestido['id'])->first();
                
                $imagen = null;
                if ($vestidoColor) {
                    $imagen = $imagenModel
                        ->where('vestido_color_id', $vestidoColor['id'])
                        ->orderBy('orden', 'ASC')
                        ->first();
                }
                
                $vestido['imagen'] = $imagen ? $imagen['ruta'] : 'placeholder.jpg';
            }
            
            $resultado[] = $vestido;
        }
        
        return $resultado;
    }
}