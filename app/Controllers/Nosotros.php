<?php

namespace App\Controllers;

use Config\WhatsApp as WhatsAppConfig;

class Nosotros extends BaseController
{
    public function __construct()
    {
        helper('whatsapp');
    }

    public function index(){
        
        return view('nosotros/index');
    }

}