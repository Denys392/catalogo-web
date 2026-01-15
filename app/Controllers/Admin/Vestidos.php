<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

class Vestidos extends BaseController
{
    protected $vestidoModel;

    public function __construct()
    {
        helper(['whatsapp', 'permisos']);
        $this->vestidoModel = new \App\Models\VestidoModel();
    }
    
    public function index()
    {
        requiere_permiso('vestido.panel');
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        $perPage = 12;
        $page = $this->request->getVar('page') ?? 1;
        
        $total = $this->vestidoModel->countAllResults(false);
        
        $vestidos = $this->vestidoModel
            ->orderBy('created_at', 'DESC')
            ->paginate($perPage, 'default', $page);
        
        foreach ($vestidos as &$vestido) {
            $vestido = $this->agregarRelacionesRapido($vestido);
        }
        
        $data = [
            'title' => 'Gestión de Vestidos',
            'activeMenu' => 'vestidos',
            'user' => $userData,
            'vestidos' => $vestidos,
            'pager' => $this->vestidoModel->pager,
            'total' => $total,
        ];
        
        return view('vestidos/index', $data);
    }

    private function agregarRelacionesRapido(array $vestido): array
    {
        $db = \Config\Database::connect();
        
        $vestido['categoria'] = $db->table('categorias')
            ->where('id', $vestido['categoria_id'])
            ->get()
            ->getRowArray();
        
        $primeraImagen = $db->query("
            SELECT i.ruta 
            FROM imagenes i
            INNER JOIN vestido_colores vc ON vc.id = i.vestido_color_id
            WHERE vc.vestido_id = ? 
            ORDER BY i.orden ASC
            LIMIT 1
        ", [$vestido['id']])->getRowArray();
        
        $vestido['imagen_principal'] = $primeraImagen['ruta'] ?? null;
        
        $vestido['colores'] = $db->query("
            SELECT c.nombre, c.hex
            FROM colores c
            INNER JOIN vestido_colores vc ON vc.color_id = c.id
            WHERE vc.vestido_id = ?
        ", [$vestido['id']])->getResultArray();
        
        $vestido['tallas'] = $db->query("
            SELECT t.nombre
            FROM tallas t
            INNER JOIN vestido_tallas vt ON vt.talla_id = t.id
            WHERE vt.vestido_id = ?
            ORDER BY t.id ASC
        ", [$vestido['id']])->getResultArray();
        
        return $vestido;
    }
    
    public function crear()
    {
        requiere_permiso('vestido.crear');
        
        $categoriaModel = new \App\Models\CategoriaModel();
        $colorModel = new \App\Models\ColorModel();
        $tallaModel = new \App\Models\TallaModel();
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        $data = [
            'title' => 'Crear Vestido',
            'activeMenu' => 'vestidos',
            'user' => $userData,
            'categorias' => $categoriaModel->findAll(),
            'colores' => $colorModel->findAll(),
            'tallas' => $tallaModel->findAll(),
        ];
        
        return view('vestidos/crear', $data);
    }
    
    public function guardar()
    {
        requiere_permiso('vestido.crear');
        
        $rules = [
            'nombre' => 'required|min_length[3]|max_length[100]',
            'categoria_id' => 'required|integer',
            'colores' => 'required',
            'tallas' => 'required',
            'imagen_portada' => 'uploaded[imagen_portada]|max_size[imagen_portada,5120]|is_image[imagen_portada]'
        ];
        
        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // 1. Subir imagen de portada
            $imagenPortada = $this->request->getFile('imagen_portada');
            $nombrePortada = null;
            
            if ($imagenPortada && $imagenPortada->isValid() && !$imagenPortada->hasMoved()) {
                $extension = $imagenPortada->getExtension();
                $nombrePortada = time() . '_portada_' . uniqid() . '.' . $extension;
                $imagenPortada->move(FCPATH . 'uploads/vestidos', $nombrePortada);
            }
            
            // 2. Preparar datos del vestido
            $vestidoData = [
                'nombre' => $this->request->getPost('nombre'),
                'descripcion' => $this->request->getPost('descripcion'),
                'categoria_id' => $this->request->getPost('categoria_id'),
                'colores' => $this->request->getPost('colores'),
                'tallas' => $this->request->getPost('tallas'),
                'estado' => 1,
                'imagen_portada_vestido' => $nombrePortada
            ];
            
            // 3. Crear vestido con relaciones
            $vestidoId = $this->vestidoModel->crearVestidoCompleto($vestidoData);
            
            if (!$vestidoId) {
                throw new \Exception('Error al crear vestido');
            }
            
            // 4. Subir imágenes por color
            $colores = $this->request->getPost('colores');
            $imagenModel = new \App\Models\ImagenModel();
            
            foreach ($colores as $colorId) {
                // Obtener el vestido_color_id recién creado
                $vestidoColor = $db->table('vestido_colores')
                    ->where('vestido_id', $vestidoId)
                    ->where('color_id', $colorId)
                    ->get()
                    ->getRowArray();
                
                if (!$vestidoColor) continue;
                
                $vestidoColorId = $vestidoColor['id'];
                
                // Obtener archivos para este color
                $files = $this->request->getFiles();
                $campoArchivo = 'imagenes_color_' . $colorId;
                
                if (isset($files[$campoArchivo])) {
                    $orden = 0;
                    foreach ($files[$campoArchivo] as $imagen) {
                        if ($imagen->isValid() && !$imagen->hasMoved()) {
                            // Validar tipo y tamaño
                            $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                            if (!in_array($imagen->getMimeType(), $tiposPermitidos)) {
                                continue;
                            }
                            
                            if ($imagen->getSize() > 5242880) { // 5MB
                                continue;
                            }
                            
                            // Generar nombre único
                            $nombreImagen = time() . '_' . uniqid() . '_' . str_replace(' ', '_', $imagen->getName());
                            
                            // Subir archivo
                            if ($imagen->move(FCPATH . 'uploads/vestidos', $nombreImagen)) {
                                // Guardar en BD
                                $db->table('imagenes')->insert([
                                    'vestido_color_id' => $vestidoColorId,
                                    'ruta' => $nombreImagen,
                                    'orden' => $orden++
                                ]);
                            }
                        }
                    }
                }
            }
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                throw new \Exception('Error en la transacción');
            }
            
            return redirect()->to('/user/vestidos')
                ->with('success', 'Vestido creado exitosamente con todas sus imágenes');
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error al crear vestido: ' . $e->getMessage());
            
            // Eliminar imagen de portada si se subió
            if (isset($nombrePortada) && file_exists(FCPATH . 'uploads/vestidos/' . $nombrePortada)) {
                unlink(FCPATH . 'uploads/vestidos/' . $nombrePortada);
            }
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al crear vestido: ' . $e->getMessage());
        }
    }
    
    public function editar($id)
    {
        requiere_permiso('vestido.editar');
        
        $vestido = $this->vestidoModel->getVestidoCompleto($id);
        
        if (!$vestido) {
            return redirect()->to('/user/vestidos')
                ->with('error', 'Vestido no encontrado');
        }
        
        $categoriaModel = new \App\Models\CategoriaModel();
        $colorModel = new \App\Models\ColorModel();
        $tallaModel = new \App\Models\TallaModel();
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        $data = [
            'title' => 'Editar Vestido',
            'activeMenu' => 'vestidos',
            'user' => $userData,
            'vestido' => $vestido,
            'categorias' => $categoriaModel->findAll(),
            'colores' => $colorModel->findAll(),
            'tallas' => $tallaModel->findAll(),
        ];
        
        return view('vestidos/editar', $data);
    }

    /**
     * Vista para gestionar imágenes del vestido
     */
    public function imagenes($vestidoId)
    {
        requiere_permiso('vestido.cambiar_imagen');
        
        $vestido = $this->vestidoModel->getVestidoCompleto($vestidoId);
        
        if (!$vestido) {
            return redirect()->to('/user/vestidos')
                ->with('error', 'Vestido no encontrado');
        }
        
        $user = auth()->user();
        $userModel = new \App\Models\UserModel();
        $userData = $userModel->getUserAsArray($user->id);
        
        $data = [
            'title' => 'Gestionar Imágenes - ' .$vestido['nombre'],
            'activeMenu' => 'vestidos',
            'user' => $userData,
            'vestido' => $vestido,
        ];
        
        return view('vestidos/imagenes', $data);
    }

    /**
     * Subir imágenes para un color específico
     */
    public function subirImagenes()
    {
        requiere_permiso('vestido.cambiar_imagen');
        
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Solicitud inválida']);
        }
        
        $vestidoColorId = $this->request->getPost('vestido_color_id');
        $imagenes = $this->request->getFiles();
        
        if (empty($imagenes['imagenes'])) {
            return $this->response->setJSON(['success' => false, 'message' => 'No se recibieron imágenes']);
        }
        
        $db = \Config\Database::connect();
        $imagenesSubidas = [];
        $errores = [];
        
        // Obtener el último orden
        $ultimoOrden = $db->table('imagenes')
            ->where('vestido_color_id', $vestidoColorId)
            ->selectMax('orden')
            ->get()
            ->getRow();
        
        $orden = ($ultimoOrden && $ultimoOrden->orden !== null) ? $ultimoOrden->orden + 1 : 0;
        
        foreach ($imagenes['imagenes'] as $imagen) {
            if ($imagen->isValid() && ! $imagen->hasMoved()) {
                // Validar tipo de archivo
                $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                if (!in_array($imagen->getMimeType(), $tiposPermitidos)) {
                    $errores[] = $imagen->getName() .': Tipo de archivo no permitido';
                    continue;
                }
                
                // Validar tamaño (máximo 5MB)
                if ($imagen->getSize() > 5242880) {
                    $errores[] = $imagen->getName() .': El archivo es muy grande (máx 5MB)';
                    continue;
                }
                
                // Generar nombre único
                $nombreArchivo = time() .'_' .uniqid() .'_' .str_replace(' ', '_', $imagen->getName());
                
                // Subir archivo
                if ($imagen->move(FCPATH .'uploads/vestidos', $nombreArchivo)) {
                    // Insertar en BD
                    $db->table('imagenes')->insert([
                        'vestido_color_id' => $vestidoColorId,
                        'ruta' => $nombreArchivo,
                        'orden' => $orden++,
                    ]);
                    
                    $imagenesSubidas[] = [
                        'id' => $db->insertID(),
                        'ruta' => $nombreArchivo,
                        'url' => base_url('uploads/vestidos/' .$nombreArchivo),
                    ];
                } else {
                    $errores[] = $imagen->getName() .': Error al subir archivo';
                }
            }
        }
        
        return $this->response->setJSON([
            'success' => true,
            'message' => count($imagenesSubidas) .' imágenes subidas correctamente',
            'imagenes' => $imagenesSubidas,
            'errores' => $errores,
        ]);
    }

    /**
     * Eliminar una imagen
     */
    public function eliminarImagen()
    {
        requiere_permiso('vestido.cambiar_imagen');
        
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Solicitud inválida']);
        }
        
        $imagenId = $this->request->getPost('imagen_id');
        $db = \Config\Database::connect();
        
        // Obtener info de la imagen
        $imagen = $db->table('imagenes')->where('id', $imagenId)->get()->getRowArray();
        
        if (!$imagen) {
            return $this->response->setJSON(['success' => false, 'message' => 'Imagen no encontrada']);
        }
        
        // Eliminar archivo físico
        $rutaCompleta = FCPATH .'uploads/vestidos/' .$imagen['ruta'];
        if (file_exists($rutaCompleta)) {
            unlink($rutaCompleta);
        }
        
        // Eliminar de BD
        $db->table('imagenes')->delete(['id' => $imagenId]);
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Imagen eliminada correctamente',
        ]);
    }

    /**
     * Actualizar orden de imágenes
     */
    public function actualizarOrdenImagenes()
    {
        requiere_permiso('vestido.cambiar_imagen');
        
        if (!$this->request->isAJAX()) {
            return $this->response->setJSON(['success' => false, 'message' => 'Solicitud inválida']);
        }
        
        $ordenImagenes = $this->request->getJSON(true);
        $db = \Config\Database::connect();
        
        foreach ($ordenImagenes as $index => $imagenId) {
            $db->table('imagenes')
                ->where('id', $imagenId)
                ->update(['orden' => $index]);
        }
        
        return $this->response->setJSON([
            'success' => true,
            'message' => 'Orden actualizado correctamente',
        ]);
    }
    
    public function actualizar($id)
    {
        requiere_permiso('vestido.editar');
        
        $rules = [
            'nombre' => 'required|min_length[3]|max_length[100]',
            'categoria_id' => 'required|integer',
            'colores' => 'required',
            'tallas' => 'required',
        ];
        
        // Si se sube nueva imagen de portada, validarla
        if ($this->request->getFile('imagen_portada')->isValid()) {
            $rules['imagen_portada'] = 'uploaded[imagen_portada]|max_size[imagen_portada,5120]|is_image[imagen_portada]';
        }
        
        if (! $this->validate($rules)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // Obtener vestido actual
            $vestidoActual = $this->vestidoModel->find($id);
            if (!$vestidoActual) {
                throw new \Exception('Vestido no encontrado');
            }
            
            $nombrePortada = $vestidoActual['imagen_portada_vestido'];
            
            // 1. Actualizar imagen de portada si hay una nueva
            $imagenPortada = $this->request->getFile('imagen_portada');
            if ($imagenPortada && $imagenPortada->isValid() && !$imagenPortada->hasMoved()) {
                // Eliminar imagen anterior del servidor
                if ($nombrePortada && file_exists(FCPATH . 'uploads/vestidos/' . $nombrePortada)) {
                    @unlink(FCPATH . 'uploads/vestidos/' . $nombrePortada);
                    log_message('info', 'Imagen de portada anterior eliminada: ' . $nombrePortada);
                }
                
                // Subir nueva imagen
                $extension = $imagenPortada->getExtension();
                $nombrePortada = time() . '_portada_' . uniqid() . '.' . $extension;
                $imagenPortada->move(FCPATH . 'uploads/vestidos', $nombrePortada);
                log_message('info', 'Nueva imagen de portada guardada: ' . $nombrePortada);
            }
            
            // 2. Preparar datos para actualizar
            $vestidoData = [
                'nombre' => $this->request->getPost('nombre'),
                'descripcion' => $this->request->getPost('descripcion'),
                'categoria_id' => $this->request->getPost('categoria_id'),
                'colores' => $this->request->getPost('colores'),
                'tallas' => $this->request->getPost('tallas'),
                'estado' => $this->request->getPost('estado') ?? 1,
                'imagen_portada_vestido' => $nombrePortada
            ];
            
            // 3. Actualizar vestido con relaciones
            if (!$this->vestidoModel->actualizarVestidoCompleto($id, $vestidoData)) {
                throw new \Exception('Error al actualizar vestido');
            }
            
            // 4. Procesar imágenes por color
            $colores = $this->request->getPost('colores');
            
            // 4.1 Eliminar imágenes marcadas
            $imagenesEliminar = $this->request->getPost('imagenes_eliminar');
            if ($imagenesEliminar) {
                $idsEliminar = explode(',', $imagenesEliminar);
                foreach ($idsEliminar as $imagenId) {
                    if (empty($imagenId)) continue;
                    
                    // Obtener info de la imagen
                    $imagen = $db->table('imagenes')->where('id', $imagenId)->get()->getRowArray();
                    if ($imagen) {
                        // Eliminar archivo físico
                        $rutaCompleta = FCPATH . 'uploads/vestidos/' . $imagen['ruta'];
                        if (file_exists($rutaCompleta)) {
                            unlink($rutaCompleta);
                        }
                        // Eliminar de BD
                        $db->table('imagenes')->delete(['id' => $imagenId]);
                    }
                }
            }
            
            // 4.2 Subir nuevas imágenes por color
            foreach ($colores as $colorId) {
                // Obtener el vestido_color_id
                $vestidoColor = $db->table('vestido_colores')
                    ->where('vestido_id', $id)
                    ->where('color_id', $colorId)
                    ->get()
                    ->getRowArray();
                
                if (!$vestidoColor) continue;
                
                $vestidoColorId = $vestidoColor['id'];
                
                // Obtener archivos para este color
                $files = $this->request->getFiles();
                $campoArchivo = 'imagenes_color_' . $colorId;
                
                if (isset($files[$campoArchivo])) {
                    // Obtener el último orden para este color
                    $ultimoOrden = $db->table('imagenes')
                        ->where('vestido_color_id', $vestidoColorId)
                        ->selectMax('orden')
                        ->get()
                        ->getRow();
                    
                    $orden = ($ultimoOrden && $ultimoOrden->orden !== null) ? $ultimoOrden->orden + 1 : 0;
                    
                    foreach ($files[$campoArchivo] as $imagen) {
                        if ($imagen->isValid() && !$imagen->hasMoved()) {
                            // Validar tipo y tamaño
                            $tiposPermitidos = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
                            if (!in_array($imagen->getMimeType(), $tiposPermitidos)) {
                                continue;
                            }
                            
                            if ($imagen->getSize() > 5242880) { // 5MB
                                continue;
                            }
                            
                            // Generar nombre único
                            $nombreImagen = time() . '_' . uniqid() . '_' . str_replace(' ', '_', $imagen->getName());
                            
                            // Subir archivo
                            if ($imagen->move(FCPATH . 'uploads/vestidos', $nombreImagen)) {
                                // Guardar en BD
                                $db->table('imagenes')->insert([
                                    'vestido_color_id' => $vestidoColorId,
                                    'ruta' => $nombreImagen,
                                    'orden' => $orden++
                                ]);
                            }
                        }
                    }
                }
            }
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                throw new \Exception('Error en la transacción');
            }
            
            return redirect()->to('/user/vestidos')
                ->with('success', 'Vestido actualizado exitosamente');
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error al actualizar vestido: ' . $e->getMessage());
            
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error al actualizar vestido: ' . $e->getMessage());
        }
    }
    
    public function eliminar($id)
    {
        requiere_permiso('vestido.eliminar');
        
        // Eliminar vestido completo
        if ($this->vestidoModel->eliminarVestidoCompleto($id)) {
            return redirect()->to('/user/vestidos')
                ->with('success', 'Vestido eliminado exitosamente');
        }
        
        return redirect()->back()
            ->with('error', 'Error al eliminar vestido');
    }
    
    /**
     * Cambiar estado (activar/desactivar)
     */
    public function cambiarEstado($id)
    {
        requiere_permiso('vestido.cambiar_estado');
        
        $vestido = $this->vestidoModel->find($id);
        
        if (!$vestido) {
            return redirect()->back()
                ->with('error', 'Vestido no encontrado');
        }
        
        $nuevoEstado = $vestido['estado'] == 1 ? 0 :  1;
        
        if ($this->vestidoModel->cambiarEstado($id, $nuevoEstado)) {
            $mensaje = $nuevoEstado == 1 ? 'activado' : 'desactivado';
            return redirect()->back()
                ->with('success', "Vestido {$mensaje} exitosamente");
        }
        
        return redirect()->back()
            ->with('error', 'Error al cambiar estado');
    }
}