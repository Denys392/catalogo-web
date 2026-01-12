<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\VestidoModel;
use App\Models\VestidoColorModel;
use App\Models\ImagenModel;
use App\Models\CategoriaModel;

class Api extends BaseController
{
    /**
     * Devuelve datos mínimos de todos los vestidos para búsqueda
     */
    public function vestidosSearch()
    {
        $vestidoModel = new VestidoModel();
        $vestidoColorModel = new VestidoColorModel();
        $imagenModel = new ImagenModel();
        $categoriaModel = new CategoriaModel();

        $vestidos = $vestidoModel
            ->where('estado', 1)
            ->findAll();

        $resultado = [];

        foreach ($vestidos as $vestido) {
            // Obtener categoría
            $categoria = $categoriaModel->find($vestido['categoria_id']);
            
            // Obtener primera imagen
            $vestidoColor = $vestidoColorModel->where('vestido_id', $vestido['id'])->first();
            $imagen = null;
            
            if ($vestidoColor) {
                $imagen = $imagenModel
                    ->where('vestido_color_id', $vestidoColor['id'])
                    ->orderBy('orden', 'ASC')
                    ->first();
            }

            $resultado[] = [
                'id' => $vestido['id'],
                'nombre' => $vestido['nombre'],
                'categoria' => $categoria ? $categoria['nombre'] : '',
                'categoria_slug' => $categoria ? $categoria['slug'] : '',
                'imagen' => $imagen ? $imagen['ruta'] : 'placeholder.jpg',
                'codigo' => str_pad($vestido['id'], 4, '0', STR_PAD_LEFT)
            ];
        }

        return $this->response->setJSON($resultado);
    }
}