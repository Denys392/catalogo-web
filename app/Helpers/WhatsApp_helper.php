<?php

use Config\WhatsApp as WhatsAppConfig;

if (!function_exists('whatsapp_config')) {
    /**
     * Obtiene la configuración de WhatsApp
     * 
     * @return WhatsAppConfig
     */
    function whatsapp_config(): WhatsAppConfig
    {
        static $config = null;
        
        if ($config === null) {
            $config = new WhatsAppConfig();
        }
        
        return $config;
    }
}

if (!function_exists('whatsapp_numero')) {
    /**
     * Obtiene el número de WhatsApp de la tienda
     * 
     * @return string
     */
    function whatsapp_numero(): string
    {
        return whatsapp_config()->numeroTienda;
    }
}

if (!function_exists('whatsapp_nombre')) {
    /**
     * Obtiene el nombre de la tienda
     * 
     * @return string
     */
    function whatsapp_nombre(): string
    {
        return whatsapp_config()->nombreTienda;
    }
}

if (!function_exists('whatsapp_url')) {
    /**
     * Genera una URL de WhatsApp con mensaje
     * Si no se proporciona número, usa el de la tienda
     * 
     * @param string|null $numero Número de teléfono (opcional)
     * @param string $mensaje Mensaje a enviar
     * @return string URL de WhatsApp
     */
    function whatsapp_url(? string $numero = null, string $mensaje = ''): string
    {
        $numero = $numero ?? whatsapp_numero();
        $mensajeCodificado = urlencode($mensaje);
        return "https://wa.me/{$numero}?text={$mensajeCodificado}";
    }
}

if (!function_exists('whatsapp_link')) {
    /**
     * Genera un enlace HTML de WhatsApp
     * 
     * @param string|null $numero Número de teléfono (opcional)
     * @param string $mensaje Mensaje
     * @param string $texto Texto del enlace
     * @param array $atributos Atributos HTML adicionales
     * @return string HTML del enlace
     */
    function whatsapp_link(
        ?string $numero = null,
        string $mensaje = '', 
        string $texto = 'Contactar por WhatsApp',
        array $atributos = []
    ): string {
        $url = whatsapp_url($numero, $mensaje);
        
        $attrs = [];
        foreach ($atributos as $key => $value) {
            $attrs[] = esc($key) . '="' . esc($value) . '"';
        }
        $attrsString = implode(' ', $attrs);
        
        return '<a href="' . $url .  '" target="_blank" ' . $attrsString . '>' 
               . esc($texto) .  '</a>';
    }
}

if (!function_exists('whatsapp_button')) {
    /**
     * Genera un botón de WhatsApp con estilos
     * 
     * @param string|null $numero Número de teléfono (opcional)
     * @param string $mensaje Mensaje
     * @param string $clase Clase CSS
     * @return string HTML del botón
     */
    function whatsapp_button(
        ?string $numero = null,
        string $mensaje = '',
        string $clase = 'btn-whatsapp'
    ): string {
        $url = whatsapp_url($numero, $mensaje);
        
        return '<a href="' . $url . '" target="_blank" class="' . esc($clase) . '">' 
               . '📱 WhatsApp</a>';
    }
}

if (!function_exists('whatsapp_telefono_formateado')) {
    /**
     * Devuelve el número formateado para mostrar
     * Ejemplo: 51987654321 → +51 987 654 321
     * 
     * @return string
     */
    function whatsapp_telefono_formateado(): string
    {
        $numero = whatsapp_numero();
        
        // Si el número tiene 11 dígitos y empieza con 51 (Perú)
        if (strlen($numero) === 11 && substr($numero, 0, 2) === '51') {
            // Formato: +51 987 654 321
            return '+51 ' . substr($numero, 2, 3) . ' ' . substr($numero, 5, 3) . ' ' . substr($numero, 8);
        }
        
        // Si no, devolver con +51 por defecto
        return '+' . $numero;
    }
}