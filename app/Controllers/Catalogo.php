<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\VestidoModel;
use App\Models\VestidoColorModel;
use App\Models\ImagenModel;
use App\Models\ColorModel;
use App\Models\VestidoTallaModel;
use App\Models\TallaModel;
use App\Models\CategoriaModel;
use Config\WhatsApp as WhatsAppConfig;

class Catalogo extends BaseController
{

    public function __construct()
    {
        helper('whatsapp');
    }
    public function index(){
        $vestidoModel = new VestidoModel();
        $categoriaModel = new CategoriaModel();
        $vestidoColorModel = new VestidoColorModel();
        $imagenModel = new ImagenModel();

        // Obtener todas las categorías
        $categorias = $categoriaModel->findAll();

        // Agrupar vestidos por categoría (máximo 3 por categoría)
        $vestidosPorCategoria = [];
        foreach ($categorias as $categoria) {
            $vestidos = $vestidoModel
                ->where('categoria_id', $categoria['id'])
                ->where('estado', 1)
                ->orderBy('created_at', 'DESC')
                ->limit(3)
                ->findAll();

            // Procesar imágenes de portada solo si hay vestidos
            if (!empty($vestidos)) {
                foreach ($vestidos as &$vestido) {
                    if (!empty($vestido['imagen_portada_vestido'])) {
                        $vestido['imagen'] = $vestido['imagen_portada_vestido'];
                    } else {
                        $vestidoColor = $vestidoColorModel->where('vestido_id', $vestido['id'])->first();
                        if ($vestidoColor) {
                            $imagen = $imagenModel
                                ->where('vestido_color_id', $vestidoColor['id'])
                                ->orderBy('orden', 'ASC')
                                ->first();
                            $vestido['imagen'] = $imagen ? $imagen['ruta'] : 'placeholder.jpg';
                        } else {
                            $vestido['imagen'] = 'placeholder.jpg';
                        }
                    }
                }
                unset($vestido);
            }

            // Agregar categoría siempre, con o sin vestidos
            $vestidosPorCategoria[] = [
                'categoria' => $categoria,
                'vestidos' => $vestidos
            ];
        }

        $data = [
            'vestidosPorCategoria' => $vestidosPorCategoria,
            'title' => 'Catálogo - Tienda de Novias'
        ];

        return view('catalogo/index', $data);
    }

    public function detalle($id){
        $vestidoModel = new VestidoModel();
        $vestido = $vestidoModel->find($id);

        if (!$vestido || $vestido['estado'] != 1) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Vestido no encontrado');
        }

        $vestidoColorModel = new VestidoColorModel();
        $imagenModel = new ImagenModel();
        $colorModel = new ColorModel();
        $vestidoTallaModel = new VestidoTallaModel();
        $tallaModel = new TallaModel();
        $categoriaModel = new CategoriaModel();

        $categoria = $categoriaModel->find($vestido['categoria_id']);

        $colores = $vestidoColorModel
            ->where('vestido_id', $id)
            ->findAll();

        $coloresConImagenes = [];

        foreach ($colores as $vc) {
            $imagenes = $imagenModel
                ->where('vestido_color_id', $vc['id'])
                ->orderBy('orden', 'ASC')
                ->findAll();

            $color = $colorModel->find($vc['color_id']);

            $coloresConImagenes[] = [
                'color' => $color['nombre'],
                'hex' => $color['hex'],
                'imagenes' => $imagenes
            ];
        }

        $tallasVestido = $vestidoTallaModel
            ->where('vestido_id', $id)
            ->findAll();
        
        $tallas = [];
        foreach ($tallasVestido as $tv) {
            $talla = $tallaModel->find($tv['talla_id']);
            if ($talla) {
                $tallas[] = $talla;
            }
        }

        $data = [
            'vestido' => $vestido,
            'categoria' => $categoria,
            'coloresConImagenes' => $coloresConImagenes,
            'tallas' => $tallas,
            'title' => $vestido['nombre']
        ];

        return view('catalogo/detalle', $data);
    }

    public function categoria($slug){
        $categoriaModel = new CategoriaModel();
        $vestidoModel = new VestidoModel();

        $categoria = $categoriaModel->where('slug', $slug)->first();

        if (!$categoria) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound('Categoría no encontrada');
        }

        $vestidos = $vestidoModel
            ->where('categoria_id', $categoria['id'])
            ->where('estado', 1)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('catalogo/categoria', [
            'title' => 'Categoría: ' . $categoria['nombre'],
            'vestidos' => $vestidos,
            'categoria' => $categoria
        ]);
    }
}