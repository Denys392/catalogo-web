<?php

namespace App\Models;

use CodeIgniter\Model;

class VestidoModel extends Model
{
    protected $table = 'vestidos';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'nombre',
        'descripcion',
        'categoria_id',
        'estado',
        'created_at',
        'imagen_portada_vestido'
    ];

    protected $useTimestamps = false;

    public function getVestidosConRelaciones(): array
    {
        $vestidos = $this->findAll();
        
        foreach ($vestidos as &$vestido) {
            $vestido = $this->agregarRelaciones($vestido);
        }
        
        return $vestidos;
    }
    
    /**
     * Obtener un vestido completo por ID
     */
    public function getVestidoCompleto(int $id): ?array
    {
        $vestido = $this->find($id);
        
        if (!$vestido) {
            return null;
        }
        
        return $this->agregarRelaciones($vestido);
    }
    
    /**
     * Agregar todas las relaciones a un vestido
     */
    private function agregarRelaciones(array $vestido): array
    {
        $db = \Config\Database::connect();
        
        // 1. Obtener categoría
        $categoria = $db->table('categorias')
            ->where('id', $vestido['categoria_id'])
            ->get()
            ->getRowArray();
        
        $vestido['categoria'] = $categoria;
        
        // 2. Obtener colores con imágenes
        $colores = $db->table('vestido_colores vc')
            ->select('vc.id as vestido_color_id, c.id as color_id, c.nombre as color_nombre, c.hex as color_hex')
            ->join('colores c', 'c.id = vc.color_id')
            ->where('vc.vestido_id', $vestido['id'])
            ->get()
            ->getResultArray();
        
        // Para cada color, obtener sus imágenes
        foreach ($colores as &$color) {
            $imagenes = $db->table('imagenes')
                ->where('vestido_color_id', $color['vestido_color_id'])
                ->orderBy('orden', 'ASC')
                ->get()
                ->getResultArray();
            
            $color['imagenes'] = $imagenes;
        }
        
        $vestido['colores'] = $colores;
        
        // 3. Obtener tallas
        $tallas = $db->table('vestido_tallas vt')
            ->select('t.id, t.nombre')
            ->join('tallas t', 't.id = vt.talla_id')
            ->where('vt.vestido_id', $vestido['id'])
            ->orderBy('t.id', 'ASC')
            ->get()
            ->getResultArray();
        
        $vestido['tallas'] = $tallas;
        
        // 4. Obtener IDs de colores y tallas (útil para formularios)
        $vestido['colores_ids'] = array_column($colores, 'color_id');
        $vestido['tallas_ids'] = array_column($tallas, 'id');
        
        // 5. Obtener primera imagen (para listados)
        $vestido['imagen_principal'] = null;
        if (! empty($colores) && !empty($colores[0]['imagenes'])) {
            $vestido['imagen_principal'] = $colores[0]['imagenes'][0]['ruta'] ?? null;
        }
        
        return $vestido;
    }
    
    /**
     * Obtener vestidos por categoría
     */
    public function getVestidosPorCategoria(int $categoriaId): array
    {
        $vestidos = $this->where('categoria_id', $categoriaId)
            ->where('estado', 1)
            ->findAll();
        
        foreach ($vestidos as &$vestido) {
            $vestido = $this->agregarRelaciones($vestido);
        }
        
        return $vestidos;
    }
    
    /**
     * Obtener vestidos activos con relaciones
     */
    public function getVestidosActivos(): array
    {
        $vestidos = $this->where('estado', 1)->findAll();
        
        foreach ($vestidos as &$vestido) {
            $vestido = $this->agregarRelaciones($vestido);
        }
        
        return $vestidos;
    }
    
    /**
     * Crear vestido completo con colores, tallas e imágenes
     */
    public function crearVestidoCompleto(array $data): ?int
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // 1. Insertar vestido
            $vestidoData = [
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null,
                'categoria_id' => $data['categoria_id'],
                'estado' => $data['estado'] ?? 1,
                'created_at' => date('Y-m-d H:i:s'),
                'imagen_portada_vestido'=> $data['imagen_portada_vestido']
            ];
            
            $this->insert($vestidoData);
            $vestidoId = $this->getInsertID();
            
            // 2. Insertar colores
            if (!empty($data['colores'])) {
                foreach ($data['colores'] as $colorId) {
                    $db->table('vestido_colores')->insert([
                        'vestido_id' => $vestidoId,
                        'color_id' => $colorId,
                    ]);
                }
            }
            
            // 3. Insertar tallas
            if (!empty($data['tallas'])) {
                foreach ($data['tallas'] as $tallaId) {
                    $db->table('vestido_tallas')->insert([
                        'vestido_id' => $vestidoId,
                        'talla_id' => $tallaId,
                    ]);
                }
            }
            
            $db->transComplete();
            
            if ($db->transStatus() === false) {
                return null;
            }
            
            return $vestidoId;
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error al crear vestido: ' . $e->getMessage());
            return null;
        }
    }
    
    /**
     * Actualizar vestido completo
     */
    public function actualizarVestidoCompleto(int $vestidoId, array $data): bool
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // 1. Actualizar vestido
            $vestidoData = [
                'nombre' => $data['nombre'],
                'descripcion' => $data['descripcion'] ?? null,
                'categoria_id' => $data['categoria_id'],
                'estado' => $data['estado'] ?? 1,
            ];
            
            // Incluir imagen de portada si está presente
            if (isset($data['imagen_portada_vestido'])) {
                $vestidoData['imagen_portada_vestido'] = $data['imagen_portada_vestido'];
            }
            
            $this->update($vestidoId, $vestidoData);
            
            // 2. Actualizar colores
            if (isset($data['colores'])) {
                // Obtener colores actuales
                $coloresActuales = $db->table('vestido_colores')
                    ->where('vestido_id', $vestidoId)
                    ->get()
                    ->getResultArray();
                
                $coloresActualesIds = array_column($coloresActuales, 'color_id');
                $coloresNuevosIds = $data['colores'];
                
                // Encontrar colores que se eliminaron
                $coloresEliminados = array_diff($coloresActualesIds, $coloresNuevosIds);
                
                // Eliminar imágenes físicas Y registros de colores eliminados
                foreach ($coloresEliminados as $colorEliminadoId) {
                    // Obtener vestido_color_id
                    $vestidoColor = $db->table('vestido_colores')
                        ->where('vestido_id', $vestidoId)
                        ->where('color_id', $colorEliminadoId)
                        ->get()
                        ->getRowArray();
                    
                    if ($vestidoColor) {
                        // Obtener imágenes de este color
                        $imagenes = $db->table('imagenes')
                            ->where('vestido_color_id', $vestidoColor['id'])
                            ->get()
                            ->getResultArray();
                        
                        // Eliminar archivos físicos
                        foreach ($imagenes as $imagen) {
                            $rutaCompleta = FCPATH . 'uploads/vestidos/' . $imagen['ruta'];
                            if (file_exists($rutaCompleta)) {
                                unlink($rutaCompleta);
                            }
                        }
                        
                        // Eliminar registros de imágenes
                        $db->table('imagenes')
                            ->where('vestido_color_id', $vestidoColor['id'])
                            ->delete();
                        
                        // Eliminar SOLO este color específico
                        $db->table('vestido_colores')
                            ->where('id', $vestidoColor['id'])
                            ->delete();
                    }
                }
                
                // Encontrar colores nuevos que se agregaron
                $coloresAAgregar = array_diff($coloresNuevosIds, $coloresActualesIds);
                
                // Insertar SOLO los colores nuevos
                foreach ($coloresAAgregar as $colorId) {
                    $db->table('vestido_colores')->insert([
                        'vestido_id' => $vestidoId,
                        'color_id' => $colorId,
                    ]);
                }
            }
            
            // 3. Actualizar tallas
            if (isset($data['tallas'])) {
                // Eliminar tallas existentes
                $db->table('vestido_tallas')
                    ->where('vestido_id', $vestidoId)
                    ->delete();
                
                // Insertar nuevas tallas
                foreach ($data['tallas'] as $tallaId) {
                    $db->table('vestido_tallas')->insert([
                        'vestido_id' => $vestidoId,
                        'talla_id' => $tallaId,
                    ]);
                }
            }
            
            $db->transComplete();
            
            return $db->transStatus() !== false;
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error al actualizar vestido: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Eliminar vestido y sus relaciones
     */
    public function eliminarVestidoCompleto(int $vestidoId): bool
    {
        $db = \Config\Database::connect();
        $db->transStart();
        
        try {
            // 1. Eliminar imágenes físicas
            $vestido = $this->getVestidoCompleto($vestidoId);
            if ($vestido) {
                foreach ($vestido['colores'] as $color) {
                    foreach ($color['imagenes'] as $imagen) {
                        $rutaCompleta = FCPATH . 'uploads/vestidos/' . $imagen['ruta'];
                        if (file_exists($rutaCompleta)) {
                            unlink($rutaCompleta);
                        }
                    }
                }
            }
            
            // 2. Eliminar imágenes de BD
            $db->table('imagenes')
                ->whereIn('vestido_color_id', function($builder) use ($vestidoId) {
                    return $builder->select('id')
                        ->from('vestido_colores')
                        ->where('vestido_id', $vestidoId);
                })
                ->delete();
            
            // 3. Eliminar colores
            $db->table('vestido_colores')
                ->where('vestido_id', $vestidoId)
                ->delete();
            
            // 4. Eliminar tallas
            $db->table('vestido_tallas')
                ->where('vestido_id', $vestidoId)
                ->delete();
            
            // 5. Eliminar vestido
            $this->delete($vestidoId);
            
            $db->transComplete();
            
            return $db->transStatus() !== false;
            
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error al eliminar vestido: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Cambiar estado del vestido (activar/desactivar)
     */
    public function cambiarEstado(int $vestidoId, int $estado): bool
    {
        return $this->update($vestidoId, ['estado' => $estado]);
    }
    
    /**
     * Buscar vestidos por nombre
     */
    public function buscarPorNombre(string $termino): array
    {
        $vestidos = $this->like('nombre', $termino)
            ->where('estado', 1)
            ->findAll();
        
        foreach ($vestidos as &$vestido) {
            $vestido = $this->agregarRelaciones($vestido);
        }
        
        return $vestidos;
    }
}