<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class WhatsApp extends BaseConfig
{
    /**
     * Número de WhatsApp de la tienda
     * Formato: código de país + número (sin + ni espacios ni guiones)
     * Ejemplo: 51927657904 para Perú
     */
    public string $numeroTienda = '927657904';
    
    /**
     * Nombre de la tienda
     */
    public string $nombreTienda = 'Tienda de Novias';
    
    /**
     * Mensaje de bienvenida predeterminado
     */
    public string $mensajeBienvenida = '¡Hola! Estoy interesado(a) en obtener más información. ';
}