<?php
/**
 * Script de Instalación Automática
 * Ejecutar una sola vez para configurar el sistema
 */

echo "==============================================\n";
echo "Instalación del Backend PHP + MySQL\n";
echo "Sistema de Calificaciones\n";
echo "==============================================\n\n";

// Paso 1: Verificar extensiones PHP
echo "1. Verificando extensiones PHP...\n";
$required_extensions = ['pdo', 'pdo_mysql', 'json', 'mbstring'];
$missing = [];

foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $missing[] = $ext;
        echo "   ✗ $ext - NO INSTALADA\n";
    } else {
        echo "   ✓ $ext\n";
    }
}

if (!empty($missing)) {
    echo "\n✗ Faltan extensiones: " . implode(', ', $missing) . "\n";
    echo "Instala las extensiones faltantes y vuelve a ejecutar este script.\n";
    exit(1);
}

echo "\n";

// Paso 2: Solicitar credenciales de MySQL
echo "2. Configuración de MySQL\n";
echo "   Ingresa las credenciales de MySQL:\n\n";

$db_host = readline("   Host (localhost): ") ?: 'localhost';
$db_name = readline("   Nombre de BD (calificaciones_db): ") ?: 'calificaciones_db';
$db_user = readline("   Usuario (root): ") ?: 'root';
$db_pass = readline("   Contraseña: ");

echo "\n";

// Paso 3: Probar conexión
echo "3. Probando conexión a MySQL...\n";

try {
    $pdo = new PDO(
        "mysql:host=$db_host;charset=utf8mb4",
        $db_user,
        $db_pass
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "   ✓ Conexión exitosa\n\n";
} catch (PDOException $e) {
    echo "   ✗ Error de conexión: " . $e->getMessage() . "\n";
    exit(1);
}

// Paso 4: Crear base de datos
echo "4. Creando base de datos...\n";

try {
    $pdo->exec("CREATE DATABASE IF NOT EXISTS $db_name CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    echo "   ✓ Base de datos '$db_name' creada\n\n";
} catch (PDOException $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Paso 5: Ejecutar schema
echo "5. Creando tablas...\n";

try {
    $pdo->exec("USE $db_name");
    $schema = file_get_contents(__DIR__ . '/database/schema.sql');
    
    // Remover comentarios y dividir por punto y coma
    $schema = preg_replace('/--.*$/m', '', $schema);
    $statements = array_filter(array_map('trim', explode(';', $schema)));
    
    foreach ($statements as $statement) {
        if (!empty($statement)) {
            $pdo->exec($statement);
        }
    }
    
    echo "   ✓ Tablas creadas exitosamente\n\n";
} catch (PDOException $e) {
    echo "   ✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

// Paso 6: Actualizar config/database.php
echo "6. Actualizando configuración...\n";

$config_content = <<<PHP
<?php
/**
 * Configuración de Base de Datos MySQL
 * Sistema de Calificaciones - Politécnico Bienvenido Caro Amancio
 */

class Database {
    private \$host = "$db_host";
    private \$db_name = "$db_name";
    private \$username = "$db_user";
    private \$password = "$db_pass";
    private \$conn;

    public function getConnection() {
        \$this->conn = null;

        try {
            \$this->conn = new PDO(
                "mysql:host=" . \$this->host . ";dbname=" . \$this->db_name . ";charset=utf8mb4",
                \$this->username,
                \$this->password
            );
            \$this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            \$this->conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        } catch(PDOException \$e) {
            echo "Error de conexión: " . \$e->getMessage();
        }

        return \$this->conn;
    }
}
?>
PHP;

file_put_contents(__DIR__ . '/config/database.php', $config_content);
echo "   ✓ Configuración actualizada\n\n";

// Paso 7: Verificar si hay datos en SQLite para migrar
echo "7. Verificando datos para migrar...\n";

$sqlite_path = __DIR__ . '/../backend/calificaciones.db';

if (file_exists($sqlite_path)) {
    echo "   ✓ Base de datos SQLite encontrada\n";
    $migrate = readline("   ¿Deseas migrar los datos ahora? (s/n): ");
    
    if (strtolower($migrate) === 's') {
        echo "\n   Ejecutando migración...\n";
        include __DIR__ . '/database/migrate_sqlite_to_mysql.php';
    } else {
        echo "   Puedes migrar los datos más tarde ejecutando:\n";
        echo "   php database/migrate_sqlite_to_mysql.php\n";
    }
} else {
    echo "   ⚠ No se encontró base de datos SQLite\n";
    echo "   Si tienes datos para migrar, coloca calificaciones.db en ../backend/\n";
}

echo "\n";

// Paso 8: Resumen
echo "==============================================\n";
echo "✅ Instalación Completada\n";
echo "==============================================\n\n";

echo "Configuración:\n";
echo "  Host: $db_host\n";
echo "  Base de datos: $db_name\n";
echo "  Usuario: $db_user\n\n";

echo "Próximos pasos:\n";
echo "  1. Configura Apache/Nginx para servir la carpeta 'api/'\n";
echo "  2. Actualiza la URL de la API en el frontend\n";
echo "  3. Prueba el endpoint: http://tu-servidor/api/health\n\n";

echo "Credenciales de administrador por defecto:\n";
echo "  Usuario: Franklin Santos\n";
echo "  Contraseña: Kadame67\n\n";

echo "Ver README.md para más información.\n";
?>
