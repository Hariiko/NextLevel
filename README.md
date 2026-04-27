# NextLevel

## Conexión a base de datos (MySQL / HeidiSQL)

Este proyecto usa un backend mínimo en PHP (PDO) para conectar con MySQL. El navegador **no** debe conectarse directamente a MySQL.

### 1) Crear la BD

- Ejecuta el script [backend/schema.sql](backend/schema.sql) en HeidiSQL.

### 2) Configurar credenciales

- Ajusta host/usuario/contraseña en [backend/config.php](backend/config.php).

### 3) Ejecutar en local (XAMPP/Laragon)

- Sirve el proyecto desde Apache (por ejemplo copiándolo a `htdocs`).
- Abre la web desde `http://localhost/.../HTML/index.html` (no desde `file://`).

### Endpoints

- Registro: `POST /backend/register.php`
- Login: `POST /backend/login.php`
