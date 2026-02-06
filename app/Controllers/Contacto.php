<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\VestidoModel;
use App\Models\ColorModel;
use App\Models\CategoriaModel;
use Config\WhatsApp as WhatsAppConfig;

class Contacto extends BaseController
{
    protected $whatsappConfig;

    public function __construct()
    {
        $this->whatsappConfig = new WhatsAppConfig();
        helper('whatsapp');
    }

    public function whatsappVestido($id)
    {
        $vestidoModel = new VestidoModel();
        $categoriaModel = new CategoriaModel();
        $colorModel = new ColorModel();

        $vestido = $vestidoModel->find($id);

        if (!$vestido) {
            return redirect()->to(base_url('catalogo'))
                ->with('error', 'Vestido no encontrado');
        }

        $categoria = $categoriaModel->find($vestido['categoria_id']);
        
        $colorNombre = $this->request->getGet('color') ?? 'No especificado';
        $tallaSeleccionada = $this->request->getGet('talla') ?? null;
        
        $vestidoCodigo = '#' .  str_pad($vestido['id'], 4, '0', STR_PAD_LEFT);
        $urlVestido = base_url('catalogo/vestido/' . $id);
        
        $mensaje = "¡Hola!  {$this->whatsappConfig->nombreTienda}\n\n" .
                  "Estoy interesado(a) en el siguiente vestido:\n\n" .
                  "*{$vestido['nombre']}*\n" .
                  " Código: {$vestidoCodigo}\n" . 
                  " Categoría: {$categoria['nombre']}\n" .
                  " Color: {$colorNombre}\n";
        
        if ($tallaSeleccionada) {
            $mensaje .= "📏 Talla: {$tallaSeleccionada}\n";
        }
        
        $mensaje .= "\n¿Podrían darme más información?\n\n" .
                   "Ver vestido:  {$urlVestido}";

        // Opcional: Guardar la consulta en base de datos
        // $this->guardarConsulta($id, $colorNombre, $tallaSeleccionada);

        // Redirigir a WhatsApp
        return redirect()->to(
            whatsapp_url($this->whatsappConfig->numeroTienda, $mensaje)
        );
    }

    /**
     * Muestra la página de contacto general
     */
    public function index()
    {
        $data = [
            'title' => 'Contáctanos',
            'whatsapp_numero' => $this->whatsappConfig->numeroTienda,
            'whatsapp_nombre' => $this->whatsappConfig->nombreTienda,
            'direccion' => $this->whatsappConfig->direccion,
            'referencia' => $this->whatsappConfig->referencia,
            'link_maps' => $this->whatsappConfig->linkMaps,
            'correo' => $this->whatsappConfig->correo
        ];

        return view('contacto/index', $data);
    }

    /**
     * Contacto general por WhatsApp
     */
    public function whatsappGeneral()
    {
        $mensaje = $this->request->getPost('mensaje') 
                   ??  $this->whatsappConfig->mensajeBienvenida;
        
        $nombre = $this->request->getPost('nombre');
        
        if ($nombre) {
            $mensaje = "Hola, soy {$nombre}.  " .  $mensaje;
        }

        return redirect()->to(
            whatsapp_url($this->whatsappConfig->numeroTienda, $mensaje)
        );
    }

    /**
     * Opcional: Guardar consultas en base de datos para análisis
     */
    private function guardarConsulta($vestidoId, $color, $talla)
    {
        // Aquí podrías guardar en una tabla de consultas
        // para analizar qué vestidos generan más interés
        
        /*
        $consultaModel = new ConsultaModel();
        $consultaModel->insert([
            'vestido_id' => $vestidoId,
            'color' => $color,
            'talla' => $talla,
            'ip' => $this->request->getIPAddress(),
            'user_agent' => $this->request->getUserAgent()->getAgentString(),
            'fecha' => date('Y-m-d H:i:s')
        ]);
        */
    }
}