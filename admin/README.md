# Panel Administrativo eLEARNING - MVC

Sistema de gestión de contenido para el sitio web eLEARNING implementado con arquitectura MVC en PHP.

## 📋 Requisitos

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Apache con mod_rewrite habilitado
- Extensiones PHP: PDO, PDO_MySQL

## 🚀 Instalación

### 1. Base de Datos

Ejecuta el archivo SQL para crear la base de datos y tablas:

```bash
mysql -u root -p < database.sql
```

O importa el archivo `database.sql` desde phpMyAdmin.

### 2. Configuración

Edita el archivo `admin/app/Config/Database.php` con tus credenciales de base de datos:

```php
$this->connection = new \PDO(
    "mysql:host=localhost;dbname=elearning_admin;charset=utf8mb4",
    "tu_usuario",      // Cambiar
    "tu_contraseña",  // Cambiar
    [...]
);
```

### 3. Permisos

Asegúrate de que la carpeta de uploads tenga permisos de escritura:

```bash
chmod -R 755 admin/public/uploads/
```

### 4. Acceso

Accede al panel administrativo en:
```
http://tudominio.com/admin/
```

**Credenciales por defecto:**
- Usuario: `admin`
- Contraseña: `admin123`

⚠️ **IMPORTANTE:** Cambia la contraseña después del primer acceso.

## 📁 Estructura del Proyecto

```
admin/
├── app/
│   ├── Config/          # Configuración (Base de datos)
│   ├── Core/            # Clases base (Model, Controller, Router)
│   ├── Models/          # Modelos de datos
│   ├── Controllers/     # Controladores
│   ├── Middleware/     # Middleware (Autenticación)
│   └── Helpers/         # Utilidades (Upload, etc.)
├── views/               # Vistas (Templates)
│   ├── layouts/         # Layouts compartidos
│   ├── auth/            # Vistas de autenticación
│   ├── dashboard/       # Dashboard
│   └── pages/           # Gestión de páginas
├── public/              # Archivos públicos
│   └── uploads/         # Imágenes subidas
└── index.php            # Punto de entrada
```

## 🎯 Funcionalidades

### Gestión de Contenido

- **Página Inicio**: Gestionar carousel, secciones, servicios
- **Acerca de**: Editar contenido y imágenes
- **Cursos**: CRUD completo de cursos
- **Equipo**: Gestionar miembros del equipo
- **Testimonios**: Administrar testimonios de clientes

### Características

- ✅ Autenticación segura con sesiones
- ✅ Subida de imágenes con validación
- ✅ Interfaz responsive
- ✅ CRUD completo para todas las entidades
- ✅ Arquitectura MVC limpia y escalable

## 🔧 Desarrollo

### Agregar Nueva Página

1. Crear modelo en `app/Models/`
2. Crear controlador en `app/Controllers/`
3. Crear vista en `views/pages/`
4. Agregar ruta en `index.php`

### Agregar Nueva Ruta

En `admin/index.php`:

```php
$router->add('ruta/nueva', 'NuevoController', 'metodo');
```

## 📝 Notas

- Las imágenes se guardan en `admin/public/uploads/`
- El formato de imágenes permitido: JPG, JPEG, PNG, GIF, WEBP
- Tamaño máximo de archivo: 5MB
- Todas las rutas requieren autenticación excepto login

## 🐛 Solución de Problemas

### Error de conexión a BD
- Verifica las credenciales en `Database.php`
- Asegúrate de que MySQL esté corriendo

### Error 404 en rutas
- Verifica que mod_rewrite esté habilitado
- Revisa el archivo `.htaccess`

### Imágenes no se suben
- Verifica permisos de la carpeta `uploads/`
- Revisa el tamaño máximo del archivo

## 📄 Licencia

Este proyecto es parte del template eLEARNING.
