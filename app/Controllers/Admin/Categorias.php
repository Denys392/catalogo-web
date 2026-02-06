<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\CategoriaModel;

class Categorias extends BaseController
{
    protected $categoriaModel;
    protected $categoriasProtegidas = [1, 2, 3]; // IDs de categorías que no se pueden editar/eliminar

    public function __construct()
    {
        $this->categoriaModel = new CategoriaModel();
    }

    public function index()
    {
        $data = [
            'title' => 'Gestión de Categorías',
            'activeMenu' => 'categorias',
            'categorias' => $this->categoriaModel->findAll()
        ];

        return view('categorias/index', $data);
    }

    public function crear()
    {
        $data = [
            'title' => 'Nueva Categoría',
            'activeMenu' => 'categorias'
        ];

         return view('categorias/crear', $data);

    }

    public function guardar()
    {
        $validation = \Config\Services::validation();
        
        $rules = [
            'nombre' => 'required|min_length[3]|max_length[100]|is_unique[categorias.nombre]',
            'slug' => 'required|min_length[3]|max_length[100]|is_unique[categorias.slug]|alpha_dash'
        ];
        
        $messages = [
            'nombre' => [
                'required' => 'El nombre es obligatorio',
                'min_length' => 'El nombre debe tener al menos 3 caracteres',
                'max_length' => 'El nombre no puede exceder 100 caracteres',
                'is_unique' => 'Esta categoría ya existe'
            ],
            'slug' => [
                'required' => 'El slug es obligatorio',
                'min_length' => 'El slug debe tener al menos 3 caracteres',
                'max_length' => 'El slug no puede exceder 100 caracteres',
                'is_unique' => 'Este slug ya existe',
                'alpha_dash' => 'El slug solo puede contener letras, números, guiones y guiones bajos'
            ]
        ];
        
        // Si se subió una imagen, agregar validación
        if ($this->request->getFile('imagen_categoria')->isValid()) {
            $rules['imagen_categoria'] = 'uploaded[imagen_categoria]|max_size[imagen_categoria,2048]|is_image[imagen_categoria]|mime_in[imagen_categoria,image/jpg,image/jpeg,image/png,image/gif]';
            $messages['imagen_categoria'] = [
                'uploaded' => 'Debes seleccionar una imagen',
                'max_size' => 'La imagen no puede pesar más de 2MB',
                'is_image' => 'El archivo debe ser una imagen válida',
                'mime_in' => 'Solo se permiten imágenes JPG, PNG o GIF'
            ];
        }
        
        $validation->setRules($rules, $messages);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $datos = [
            'nombre' => $this->request->getPost('nombre'),
            'slug' => $this->request->getPost('slug')
        ];
        
        // Procesar imagen si fue subida
        $imagen = $this->request->getFile('imagen_categoria');
        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            $nombreImagen = $imagen->getRandomName();
            $imagen->move(WRITEPATH . '../public/uploads/categorias', $nombreImagen);
            $datos['image_categoria'] = $nombreImagen;
        }

        if ($this->categoriaModel->insert($datos)) {
            return redirect()->to('user/categorias')->with('success', 'Categoría creada exitosamente');
        }

        return redirect()->back()->withInput()->with('error', 'Error al crear la categoría');
    }

    public function editar($id = null)
    {
        if (!$id) {
            return redirect()->to('user/categorias')->with('error', 'ID de categoría no proporcionado');
        }

        // Verificar si es una categoría protegida
        if (in_array($id, $this->categoriasProtegidas)) {
            return redirect()->to('user/categorias')->with('error', 'Esta categoría es del sistema y no se puede editar');
        }

        $categoria = $this->categoriaModel->find($id);

        if (!$categoria) {
            return redirect()->to('user/categorias')->with('error', 'Categoría no encontrada');
        }

        $data = [
            'title' => 'Editar Categoría',
            'activeMenu' => 'categorias',
            'categoria' => $categoria
        ];

         return view('categorias/editar', $data);
    }

    public function actualizar($id = null)
    {
        if (!$id) {
            return redirect()->to('user/categorias')->with('error', 'ID de categoría no proporcionado');
        }

        // Verificar si es una categoría protegida
        if (in_array($id, $this->categoriasProtegidas)) {
            return redirect()->to('user/categorias')->with('error', 'Esta categoría es del sistema y no se puede editar');
        }
        
        // Obtener categoría actual
        $categoriaActual = $this->categoriaModel->find($id);
        if (!$categoriaActual) {
            return redirect()->to('user/categorias')->with('error', 'Categoría no encontrada');
        }

        $validation = \Config\Services::validation();
        
        $rules = [
            'nombre' => "required|min_length[3]|max_length[100]|is_unique[categorias.nombre,id,{$id}]",
            'slug' => "required|min_length[3]|max_length[100]|is_unique[categorias.slug,id,{$id}]|alpha_dash"
        ];
        
        $messages = [
            'nombre' => [
                'required' => 'El nombre es obligatorio',
                'min_length' => 'El nombre debe tener al menos 3 caracteres',
                'max_length' => 'El nombre no puede exceder 100 caracteres',
                'is_unique' => 'Esta categoría ya existe'
            ],
            'slug' => [
                'required' => 'El slug es obligatorio',
                'min_length' => 'El slug debe tener al menos 3 caracteres',
                'max_length' => 'El slug no puede exceder 100 caracteres',
                'is_unique' => 'Este slug ya existe',
                'alpha_dash' => 'El slug solo puede contener letras, números, guiones y guiones bajos'
            ]
        ];
        
        // Si se subió una imagen, agregar validación
        $imagen = $this->request->getFile('imagen_categoria');
        if ($imagen && $imagen->isValid()) {
            $rules['imagen_categoria'] = 'uploaded[imagen_categoria]|max_size[imagen_categoria,2048]|is_image[imagen_categoria]|mime_in[imagen_categoria,image/jpg,image/jpeg,image/png,image/gif]';
            $messages['imagen_categoria'] = [
                'uploaded' => 'Debes seleccionar una imagen',
                'max_size' => 'La imagen no puede pesar más de 2MB',
                'is_image' => 'El archivo debe ser una imagen válida',
                'mime_in' => 'Solo se permiten imágenes JPG, PNG o GIF'
            ];
        }
        
        $validation->setRules($rules, $messages);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $datos = [
            'nombre' => $this->request->getPost('nombre'),
            'slug' => $this->request->getPost('slug')
        ];
        
        // Manejar imagen
        $eliminarImagen = $this->request->getPost('eliminar_imagen');
        
        // Si se marca para eliminar la imagen actual
        if ($eliminarImagen && !empty($categoriaActual['image_categoria'])) {
            $rutaImagen = WRITEPATH . '../public/uploads/categorias/' . $categoriaActual['image_categoria'];
            if (file_exists($rutaImagen)) {
                unlink($rutaImagen);
            }
            $datos['image_categoria'] = null;
        }
        
        // Si se subió una nueva imagen
        if ($imagen && $imagen->isValid() && !$imagen->hasMoved()) {
            // Eliminar imagen anterior si existe
            if (!empty($categoriaActual['image_categoria'])) {
                $rutaImagen = WRITEPATH . '../public/uploads/categorias/' . $categoriaActual['image_categoria'];
                if (file_exists($rutaImagen)) {
                    unlink($rutaImagen);
                }
            }
            
            // Subir nueva imagen
            $nombreImagen = $imagen->getRandomName();
            $imagen->move(WRITEPATH . '../public/uploads/categorias', $nombreImagen);
            $datos['image_categoria'] = $nombreImagen;
        }

        if ($this->categoriaModel->update($id, $datos)) {
            return redirect()->to('user/categorias')->with('success', 'Categoría actualizada exitosamente');
        }

        return redirect()->back()->withInput()->with('error', 'Error al actualizar la categoría');
    }

    public function eliminar($id = null)
    {
        if (!$id) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'ID de categoría no proporcionado'
            ]);
        }

        // Verificar si es una categoría protegida
        if (in_array($id, $this->categoriasProtegidas)) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Esta categoría es del sistema y no se puede eliminar'
            ]);
        }

        // Verificar si la categoría tiene vestidos asociados
        $db = \Config\Database::connect();
        $vestidosCount = $db->table('vestidos')->where('categoria_id', $id)->countAllResults();

        if ($vestidosCount > 0) {
            return $this->response->setJSON([
                'success' => false,
                'message' => "No se puede eliminar la categoría porque tiene {$vestidosCount} vestido(s) asociado(s)"
            ]);
        }
        
        // Obtener categoría para eliminar su imagen
        $categoria = $this->categoriaModel->find($id);
        
        if ($this->categoriaModel->delete($id)) {
            // Eliminar imagen si existe
            if (!empty($categoria['image_categoria'])) {
                $rutaImagen = WRITEPATH . '../public/uploads/categorias/' . $categoria['image_categoria'];
                if (file_exists($rutaImagen)) {
                    unlink($rutaImagen);
                }
            }
            
            return $this->response->setJSON([
                'success' => true,
                'message' => 'Categoría eliminada exitosamente'
            ]);
        }

        return $this->response->setJSON([
            'success' => false,
            'message' => 'Error al eliminar la categoría'
        ]);
    }
}
