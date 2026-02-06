<?php

namespace Config;

use CodeIgniter\Config\BaseConfig;

class WhatsApp extends BaseConfig
{
    /**
     * Número de WhatsApp de la tienda
     * Formato: código de país + número (sin + ni espacios ni guiones)
     * Ejemplo: 51987654321 para Perú (+51 987 654 321)
     */
    public string $numeroTienda = '51987654321';
    
    /**
     * Nombre de la tienda
     */
    public string $nombreTienda = 'Tienda de Novias';
    
    /**
     * Mensaje de bienvenida predeterminado
     */
    public string $mensajeBienvenida = '¡Hola! Estoy interesado(a) en obtener más información. ';
    
    /**
     * Dirección de la tienda
     */
    public string $direccion = 'Jr.Huallaga 311, Lima 15001';
    
    /**
     * Referencia de ubicación
     */
    public string $referencia = 'Galería El Virrey de Santa Fe';
    
    /**
     * Enlace de Google Maps
     */
    public string $linkMaps = 'https://maps.app.goo.gl/ecUNqEkt2H3nA6Wr8';

    public string $correo = "noviasconamor@gmail.com" ;
}