<?php
// Test conexión a BD estudiante2026
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

if ($conn) {
    echo "✓ Conexión exitosa a estudiante2026\n";
    
    // Probar consulta simple
    $stmt = $conn->query("SELECT COUNT(*) as total FROM administradores");
    $result = $stmt->fetch();
    echo "✓ Total de administradores: " . $result['total'] . "\n";
    
    $stmt = $conn->query("SELECT usuario FROM administradores LIMIT 1");
    $result = $stmt->fetch();
    echo "✓ Admin: " . $result['usuario'] . "\n";
} else {
    echo "✗ Error: No se pudo conectar a la base de datos\n";
}
?>
