# Formulario de Producto

Aplicación web para el registro de productos con PHP y PostgreSQL.

## Requisitos

- PHP 8.0 o superior
- PostgreSQL 13 o superior
- pgAdmin (para gestionar la base de datos)

## Instalación

### 1. Clonar el repositorio

```bash
git clone <url-del-repositorio>
cd proyecto_producto
```

### 2. Configurar variables de entorno

Copia el archivo de ejemplo y completa tus credenciales:

```bash
cp .env.example .env
```

Edita `.env`:

```
DB_HOST=localhost
DB_PORT=5432
DB_NAME=formulario_producto
DB_USER=postgres
DB_PASS=tu_contraseña
```

### 3. Crear la base de datos

1. Abre **pgAdmin**
2. Clic derecho en **Databases** → **Create** → **Database**
3. Nombre: `formulario_producto` → **Save**
4. Clic derecho en `formulario_producto` → **Query Tool**
5. Abre el archivo `producto.sql` → **Ejecutar (▶)**

### 4. Habilitar el driver de PostgreSQL en PHP

Abre tu `php.ini` (puedes encontrar la ruta con `php --ini`) y descomenta las siguientes líneas quitando el `;`:

```ini
extension=pdo_pgsql
extension=pgsql
```

### 5. Levantar el servidor

Desde la carpeta raíz del proyecto:

```bash
php -S localhost:8000
```

### 6. Abrir en el navegador

```
http://localhost:8000
```

## Estructura del proyecto

```
proyecto_producto/
├── .env                  ← Variables de entorno (no se sube a git)
├── .env.example          ← Plantilla de variables de entorno
├── .gitignore
├── index.php             ← Formulario principal
├── producto.sql          ← Script de creación de tablas y datos
├── api/
│   └── productos.php     ← Endpoints PHP (AJAX)
├── config/
│   └── db.php            ← Conexión a la base de datos
├── js/
│   └── formulario.js     ← Validaciones y llamadas AJAX
└── styles/
    └── formulario.css    ← Estilos
```
