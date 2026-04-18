# Guía de Instalación Rápida - Backend PHP + MySQL

## ⚡ Instalación en 5 Pasos

### Paso 1: Instalar Requisitos

```bash
# Ubuntu/Debian
sudo apt update
sudo apt install apache2 php php-mysql php-mbstring php-json mysql-server

# Habilitar mod_rewrite
sudo a2enmod rewrite
sudo systemctl restart apache2
```

### Paso 2: Crear Base de Datos

```bash
# Acceder a MySQL
sudo mysql -u root -p

# Ejecutar en MySQL:
```

```sql
CREATE DATABASE calificaciones_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER 'calificaciones_user'@'localhost' IDENTIFIED BY 'tu_password_seguro';
GRANT ALL PRIVILEGES ON calificaciones_db.* TO 'calificaciones_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
```

```bash
# Importar schema
mysql -u root -p calificaciones_db < database/schema.sql
```

### Paso 3: Configurar Conexión

Editar `config/database.php`:

```php
private $host = "localhost";
private $db_name = "calificaciones_db";
private $username = "calificaciones_user";
private $password = "tu_password_seguro";
```

### Paso 4: Migrar Datos

```bash
cd database
php migrate_sqlite_to_mysql.php
```

### Paso 5: Configurar Apache

#### Opción A: Subdirectorio (Más Fácil)

```bash
# Copiar a /var/www/html
sudo cp -r backend-php /var/www/html/api

# Dar permisos
sudo chown -R www-data:www-data /var/www/html/api
sudo chmod -R 755 /var/www/html/api
```

URL de la API: `http://localhost/api/api/`

#### Opción B: Virtual Host (Recomendado)

Crear `/etc/apache2/sites-available/calificaciones-api.conf`:

```apache
<VirtualHost *:80>
    ServerName api.calificaciones.local
    DocumentRoot /ruta/completa/a/backend-php/api
    
    <Directory /ruta/completa/a/backend-php/api>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/calificaciones-api-error.log
    CustomLog ${APACHE_LOG_DIR}/calificaciones-api-access.log combined
</VirtualHost>
```

```bash
# Habilitar sitio
sudo a2ensite calificaciones-api
sudo systemctl reload apache2

# Agregar a /etc/hosts
echo "127.0.0.1 api.calificaciones.local" | sudo tee -a /etc/hosts
```

URL de la API: `http://api.calificaciones.local/api/`

## 🧪 Probar Instalación

```bash
# Probar health check
curl http://localhost/api/api/health
# o
curl http://api.calificaciones.local/api/health
```

Respuesta esperada:
```json
{
  "success": true,
  "mensaje": "Servidor funcionando correctamente",
  "timestamp": "2026-03-17T10:30:00+00:00"
}
```

## 🔧 Actualizar Frontend

Cambiar en TODOS los archivos JavaScript:

```javascript
// Antes
const API_URL = 'http://localhost:5000/api';

// Después (Opción A - Subdirectorio)
const API_URL = 'http://localhost/api/api';

// Después (Opción B - Virtual Host)
const API_URL = 'http://api.calificaciones.local/api';
```

Archivos a actualizar:
- `calificaciones.js`
- `boletin-form.js`
- `admin-estudiantes.js`
- `ver-boletin-estudiante.js`
- `diagnostico-sistema.html`

## ✅ Verificar que Todo Funciona

1. Health check responde ✓
2. Login de administrador funciona ✓
3. Listar estudiantes funciona ✓
4. Frontend carga correctamente ✓

## 🐛 Problemas Comunes

### "Access denied for user"
- Verificar usuario y contraseña en `config/database.php`
- Verificar que el usuario MySQL tenga permisos

### "404 Not Found"
- Verificar que mod_rewrite esté habilitado
- Verificar que `.htaccess` existe en `api/`
- Verificar `AllowOverride All` en configuración de Apache

### "CORS policy error"
- Verificar que `config/cors.php` esté incluido
- Verificar headers en respuestas del servidor

## 📞 Soporte

Ver `README.md` para documentación completa.
