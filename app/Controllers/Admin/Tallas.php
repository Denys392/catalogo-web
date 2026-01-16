<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Tallas extends BaseController
{
    protected $tallaModel;

    public function __construct()
    {
        helper(['permisos']);
        $this->tallaModel = new \App\Models\TallaModel();
    }

    /**
     * Listado de tallas
     */
    public function index()
    {
        requiere_permiso('talla.panel');
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);

        $data = [
            'title' => 'Gestión de Tallas',
            'activeMenu' => 'tallas',
            'user' => $userData,
            'tallas' => $this->tallaModel->orderBy('id', 'ASC')->findAll(),
        ];

        return view('tallas/index', $data);
    }

    /**
     * Formulario de crear talla
     */
    public function crear()
    {
        requiere_permiso('talla.crear');
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);

        $data = [
            'title' => 'Crear Talla',
            'activeMenu' => 'tallas',
            'user' => $userData,
        ];

        return view('tallas/crear', $data);
    }

    /**
     * Guardar nueva talla
     */
    public function guardar()
    {
        requiere_permiso('talla.crear');
        
        $rules = [
            'nombre' => 'required|min_length[1]|max_length[20]|is_unique[tallas.nombre]',
        ];
        
        $messages = [
            'nombre' => [
                'required' => 'El nombre de la talla es obligatorio',
                'min_length' => 'El nombre debe tener al menos 1 carácter',
                'max_length' => 'El nombre no puede exceder 20 caracteres',
                'is_unique' => 'Esta talla ya existe',
            ],
        ];
        
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'nombre' => strtoupper(trim($this->request->getPost('nombre'))),
        ];
        
        if ($this->tallaModel->insert($data)) {
            return redirect()->to('/user/tallas')
                ->with('success', 'Talla creada exitosamente');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear la talla');
        }
    }

    /**
     * Formulario de editar talla
     */
    public function editar($id)
    {
        requiere_permiso('talla.editar');
        
        $talla = $this->tallaModel->find($id);
        
        if (!$talla) {
            return redirect()->to('/user/tallas')
                ->with('error', 'Talla no encontrada');
        }
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        $data = [
            'title' => 'Editar Talla',
            'activeMenu' => 'tallas',
            'user' => $userData,
            'talla' => $talla,
        ];
        
        return view('tallas/editar', $data);
    }

    /**
     * Actualizar talla
     */
    public function actualizar($id)
    {
        requiere_permiso('talla.editar');
        
        $talla = $this->tallaModel->find($id);
        
        if (!$talla) {
            return redirect()->to('/user/tallas')
                ->with('error', 'Talla no encontrada');
        }
        
        $rules = [
            'nombre' => "required|min_length[1]|max_length[20]|is_unique[tallas.nombre,id,{$id}]",
        ];
        
        $messages = [
            'nombre' => [
                'required' => 'El nombre de la talla es obligatorio',
                'min_length' => 'El nombre debe tener al menos 1 carácter',
                'max_length' => 'El nombre no puede exceder 20 caracteres',
                'is_unique' => 'Esta talla ya existe',
            ],
        ];
        
        if (!$this->validate($rules, $messages)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }
        
        $data = [
            'nombre' => strtoupper(trim($this->request->getPost('nombre'))),
        ];
        
        if ($this->tallaModel->update($id, $data)) {
            return redirect()->to('/user/tallas')
                ->with('success', 'Talla actualizada exitosamente');
        } else {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al actualizar la talla');
        }
    }

    /**
     * Eliminar talla
     */
    public function eliminar($id)
    {
        requiere_permiso('talla.eliminar');
        
        // Verificar que sea una solicitud POST
        if (strtolower($this->request->getMethod()) !== 'post') {
            return redirect()->to('/user/tallas')
                ->with('error', 'Solicitud inválida');
        }
        
        $talla = $this->tallaModel->find($id);
        
        if (!$talla) {
            return redirect()->to('/user/tallas')
                ->with('error', 'Talla no encontrada');
        }
        
        // Verificar si la talla está siendo usada en algún vestido
        $db = \Config\Database::connect();
        $enUso = $db->table('vestido_tallas')
            ->where('talla_id', $id)
            ->countAllResults();
        
        if ($enUso > 0) {
            return redirect()->to('/user/tallas')
                ->with('error', "No se puede eliminar la talla '{$talla['nombre']}' porque está siendo usada en {$enUso} vestido(s)");
        }
        
        if ($this->tallaModel->delete($id)) {
            return redirect()->to('/user/tallas')
                ->with('success', 'Talla eliminada exitosamente');
        } else {
            return redirect()->to('/user/tallas')
                ->with('error', 'Error al eliminar la talla');
        }
    }
}