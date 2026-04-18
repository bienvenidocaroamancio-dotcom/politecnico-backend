<?php
/**
 * Script de Prueba de Conexión
 * Verifica que la configuración de MySQL sea correcta
 */

require_once 'config/database.php';

echo "==============================================\n";
echo "Prueba de Conexión MySQL\n";
echo "==============================================\n\n";

$database = new Database();
$db = $database->getConnection();

if ($db) {
    echo "✓ Conexión exitosa a MySQL\n\n";
    
    // Probar consulta
    try {
        $query = "SELECT COUNT(*) as total FROM estudiantes";
        $stmt = $db->query($query);
        $result = $stmt->fetch();
        
        echo "✓ Consulta exitosa\n";
        echo "  Total de estudiantes: " . $result['total'] . "\n\n";
        
        // Listar tablas
        $query = "SHOW TABLES";
        $stmt = $db->query($query);
        $tables = $stmt->fetchAll(PDO::FETCH_COLUMN);
        
        echo "Tablas en la base de datos:\n";
        foreach ($tables as $table) {
            echo "  - $table\n";
        }
        
        echo "\n✅ Todo funciona correctamente\n";
        
    } catch (PDOException $e) {
        echo "✗ Error en consulta: " . $e->getMessage() . "\n";
    }
} else {
    echo "✗ Error de conexión\n";
    echo "Verifica la configuración en config/database.php\n";
}
?>
