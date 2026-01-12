# Novias con Amor – Sistema Web

Sistema web desarrollado con **CodeIgniter 4** para la gestión y visualización del catálogo de vestidos de la tienda *Novias con Amor*.

## Descripción

Este proyecto corresponde a un sistema web full-stack que incluye:

* Catálogo público de vestidos
* Categorías y navegación por slug
* Galería de imágenes
* Búsqueda interactiva
* Estructura preparada para administración, roles y autenticación

Actualmente, el sistema se encuentra en fase inicial con enfoque en el frontend público y la base del backend.

---

## 🛠 Tecnologías utilizadas

* PHP 8.1+
* CodeIgniter 4
* MySQL
* HTML5, CSS3, JavaScript
* PHPUnit (tests iniciales)

---

## Instalación

```bash
composer install
```

Configurar:

* `app.baseURL`
* credenciales de base de datos

Ejecutar el servidor de desarrollo:

```bash
php spark serve
```

---

## Testing

```bash
php vendor/bin/phpunit
```

Incluye:

* tests de base de datos
* tests de sesión
* health check del sistema

---

## Estado del proyecto

* Catálogo público
* Estructura MVC base
* Migraciones y seeders de ejemplo
* Búsqueda en frontend

Pendiente:

* Panel administrativo
* Autenticación de usuarios
* Roles y permisos
* Gestión de contenido

---

## Framework

Este proyecto está construido sobre **CodeIgniter 4**
Documentación oficial: [https://codeigniter.com/user_guide/](https://codeigniter.com/user_guide/)

---

## Origen del proyecto

Este sistema es una **evolución y mejora** de un proyecto académico desarrollado originalmente en la universidad.
La versión actual amplía y reorganiza la arquitectura, moderniza el frontend y prepara el backend para un entorno
más cercano a producción, incluyendo pruebas, estructura modular y buenas prácticas.

El desarrollo actual es independiente y continúa fuera del contexto académico.

## Créditos

Parte del diseño inicial de vistas y estructura visual se inspiró en un proyecto universitario
desarrollado junto con:

- **LeonardoJCode** – apoyo en maquetación y diseño de vistas en la versión académica
GitHub: https://github.com/LeonardoJCode

La implementación actual, la arquitectura del sistema y la evolución del proyecto han sido
realizadas de manera independiente.

