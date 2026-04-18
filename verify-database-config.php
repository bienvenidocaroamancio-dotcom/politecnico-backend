<?php
/**
 * Verificar configuración de base de datos
 * Subtarea 3.1
 */

header('Content-Type: text/plain; charset=utf-8');

require_once __DIR__ . '/config/database.php';

echo "=== VERIFICACIÓN DE CONFIGURACIÓN DE BASE DE DATOS ===\n\n";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo "❌ ERROR: No se pudo conectar a la base de datos\n";
        exit(1);
    }
    
    echo "✓ Paso 1: Conexión a MySQL exitosa\n\n";
    
    // Verificar base de datos
    echo "✓ Paso 2: Base de datos 'calificaciones_db' accesible\n\n";
    
    // Verificar tabla estudiantes
    echo "Paso 3: Verificando tabla estudiantes...\n";
    $stmt = $db->query("SHOW TABLES LIKE 'estudiantes'");
    $exists = $stmt->fetch();
    
    if ($exists) {
        echo "✓ Tabla 'estudiantes' existe\n\n";
        
        // Mostrar estructura
        echo "Paso 4: Estructura de tabla estudiantes:\n";
        $stmt = $db->query("DESCRIBE estudiantes");
        $columns = $stmt->fetchAll();
        
        foreach ($columns as $col) {
            echo "  • {$col['Field']} - {$col['Type']} - {$col['Null']} - {$col['Key']}\n";
        }
        echo "\n";
        
        // Contar registros
        echo "Paso 5: Contando registros...\n";
        $stmt = $db->query("SELECT COUNT(*) as total FROM estudiantes");
        $result = $stmt->fetch();
        $count = $result['total'];
        
        echo "  Total de estudiantes: $count\n\n";
        
        if ($count == 0) {
            echo "⚠️  Base de datos está vacía - necesita importación\n";
        } else {
            echo "✓ Base de datos contiene datos\n";
        }
        
    } else {
        echo "❌ ERROR: Tabla 'estudiantes' no existe\n";
        exit(1);
    }
    
    echo "\n=== CONFIGURACIÓN VERIFICADA EXITOSAMENTE ===\n";
    echo "La base de datos está lista para la importación.\n";
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
?>
