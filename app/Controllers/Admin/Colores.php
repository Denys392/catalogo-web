<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Colores extends BaseController
{
    protected $colorModel;
    
    public function __construct()
    {
        helper(['permisos']);
        $this->colorModel = new \App\Models\ColorModel();
    }
    
    /**
     * Listado de colores
     */
    public function index()
    {
        requiere_permiso('color.panel');
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        $data = [
            'title' => 'Gestión de Colores',
            'activeMenu' => 'colores',
            'user' => $userData,
            'colores' => $this->colorModel->orderBy('id', 'ASC')->findAll(),
        ];
        
        return view('colores/index', $data);
    }
    
    /**
     * Formulario de crear color
     */
    public function crear()
    {
        requiere_permiso('color.crear');
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        $data = [
            'title' => 'Crear Color',
            'activeMenu' => 'colores',
            'user' => $userData,
        ];
        
        return view('colores/crear', $data);
    }
    
    /**
     * Guardar nuevo color
     */
    public function guardar()
    {
        requiere_permiso('color.crear');
        
        $rules = [
            'nombre' => 'required|min_length[2]|max_length[50]|is_unique[colores.nombre]',
            'hex' => 'required|regex_match[/^#[0-9A-Fa-f]{6}$/]',
        ];
        
        $messages = [
            'nombre' => [
                'required' => 'El nombre del color es obligatorio',
                'min_length' => 'El nombre debe tener al menos 2 caracteres',
                'max_length' => 'El nombre no puede exceder 50 caracteres',
                'is_unique' => 'Este color ya existe',
            ],
            'hex' => [
                'required' => 'El código hexadecimal es obligatorio',
                'regex_match' => 'El código hexadecimal debe tener el formato #RRGGBB',
            ],
        ];
        
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'nombre' => trim($this->request->getPost('nombre')),
            'hex' => strtoupper(trim($this->request->getPost('hex'))),
        ];
        
        if ($this->colorModel->insert($data)) {
            return redirect()->to('/user/colores')
                ->with('success', 'Color creado exitosamente');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear el color');
        }
    }
    
    /**
     * Formulario de editar color
     */
    public function editar($id)
    {
        requiere_permiso('color.editar');
        
        $color = $this->colorModel->find($id);
        
        if (!$color) {
            return redirect()->to('/user/colores')
                ->with('error', 'Color no encontrado');
        }
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        $data = [
            'title' => 'Editar Color',
            'activeMenu' => 'colores',
            'user' => $userData,
            'color' => $color,
        ];
        
        return view('colores/editar', $data);
    }
    
    /**
     * Actualizar color
     */
    public function actualizar($id)
    {
        requiere_permiso('color.editar');
        
        $color = $this->colorModel->find($id);
        
        if (!$color) {
            return redirect()->to('/user/colores')
                ->with('error', 'Color no encontrado');
        }
        
        $rules = [
            'nombre' => "required|min_length[2]|max_length[50]|is_unique[colores.nombre,id,{$id}]",
            'hex' => 'required|regex_match[/^#[0-9A-Fa-f]{6}$/]',
        ];
        
        $messages = [
            'nombre' => [
                'required' => 'El nombre del color es obligatorio',
                'min_length' => 'El nombre debe tener al menos 2 caracteres',
                'max_length' => 'El nombre no puede exceder 50 caracteres',
                'is_unique' => 'Este color ya existe',
            ],
            'hex' => [
                'required' => 'El código hexadecimal es obligatorio',
                'regex_match' => 'El código hexadecimal debe tener el formato #RRGGBB',
            ],
        ];
        
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'nombre' => trim($this->request->getPost('nombre')),
            'hex' => strtoupper(trim($this->request->getPost('hex'))),
        ];
        
        if ($this->colorModel->update($id, $data)) {
            return redirect()->to('/user/colores')
                ->with('success', 'Color actualizado exitosamente');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al actualizar el color');
        }
    }
    
    /**
     * Eliminar color
     */
    public function eliminar($id)
    {
        requiere_permiso('color.eliminar');
        
        // Verificar que sea una solicitud POST
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to('/user/colores')
                ->with('error', 'Solicitud inválida');
        }
        
        $color = $this->colorModel->find($id);
        
        if (!$color) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Color no encontrado'
                ]);
            }
            return redirect()->to('/user/colores')
                ->with('error', 'Color no encontrado');
        }
        
        // Verificar si el color está siendo usado en algún vestido
        $db = \Config\Database::connect();
        $enUso = $db->table('vestido_colores')
            ->where('color_id', $id)
            ->countAllResults();
        
        if ($enUso > 0) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => "No se puede eliminar el color '{$color['nombre']}' porque está siendo usado en {$enUso} vestido(s)"
                ]);
            }
            return redirect()->to('/user/colores')
                ->with('error', "No se puede eliminar el color '{$color['nombre']}' porque está siendo usado en {$enUso} vestido(s)");
        }
        
        if ($this->colorModel->delete($id)) {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => true,
                    'message' => 'Color eliminado exitosamente'
                ]);
            }
            return redirect()->to('/user/colores')
                ->with('success', 'Color eliminado exitosamente');
        } else {
            if ($this->request->isAJAX()) {
                return $this->response->setJSON([
                    'success' => false,
                    'message' => 'Error al eliminar el color'
                ]);
            }
            return redirect()->to('/user/colores')
                ->with('error', 'Error al eliminar el color');
        }
    }
}