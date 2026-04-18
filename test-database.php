<?php
/**
 * Script de prueba para verificar estado de la base de datos
 */

header('Content-Type: text/plain; charset=utf-8');

require_once __DIR__ . '/config/database.php';

echo "=== TEST EXPLORATORIO: Condición de Bug ===\n\n";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    if (!$db) {
        echo "❌ ERROR: No se pudo conectar a la base de datos\n";
        exit(1);
    }
    
    echo "✓ Conexión a base de datos exitosa\n\n";
    
    // Test 1: Contar estudiantes
    echo "Test 1: Verificando cantidad de estudiantes en la base de datos...\n";
    $stmt = $db->query("SELECT COUNT(*) as total FROM estudiantes");
    $result = $stmt->fetch();
    $count = $result['total'];
    
    echo "  - Registros en tabla estudiantes: $count\n";
    
    if ($count == 0) {
        echo "  ✗ FALLO: Base de datos vacía (bug confirmado)\n";
        echo "  Expected: ~300 estudiantes\n";
        echo "  Actual: 0 estudiantes\n\n";
    } else {
        echo "  ✓ PASÓ: Base de datos contiene $count estudiantes\n\n";
    }
    
    // Test 2: Verificar estructura de tabla
    echo "Test 2: Verificando estructura de tabla estudiantes...\n";
    $stmt = $db->query("DESCRIBE estudiantes");
    $columns = $stmt->fetchAll();
    
    echo "  - Columnas encontradas: " . count($columns) . "\n";
    foreach ($columns as $col) {
        echo "    • {$col['Field']} ({$col['Type']})\n";
    }
    echo "\n";
    
    // Test 3: Verificar archivo Excel
    echo "Test 3: Verificando existencia de archivos de datos...\n";
    
    $excelPath = __DIR__ . '/../estudiantes2026.xlsx';
    $csvPath = __DIR__ . '/../estudiantes2026.csv';
    
    $excelExists = file_exists($excelPath);
    $csvExists = file_exists($csvPath);
    
    echo "  - Archivo Excel (.xlsx): " . ($excelExists ? "✓ Existe" : "✗ No existe") . "\n";
    echo "  - Archivo CSV (.csv): " . ($csvExists ? "✓ Existe" : "✗ No existe") . "\n";
    
    if ($csvExists) {
        $lines = count(file($csvPath)) - 1; // -1 para excluir header
        echo "  - Registros en CSV: $lines\n";
    }
    
    echo "\n";
    
    // Resumen
    echo "=== RESUMEN ===\n\n";
    
    if ($count == 0 && ($excelExists || $csvExists)) {
        echo "RESULTADO: Bug confirmado\n";
        echo "- Base de datos está vacía (0 estudiantes)\n";
        echo "- Archivo de datos disponible para importar\n";
        echo "- Acción requerida: Ejecutar script de importación\n";
    } elseif ($count > 0) {
        echo "RESULTADO: Base de datos poblada\n";
        echo "- Total de estudiantes: $count\n";
        echo "- Bug ya fue corregido o no existe\n";
    } else {
        echo "RESULTADO: Problema crítico\n";
        echo "- Base de datos vacía\n";
        echo "- No se encontró archivo de datos para importar\n";
    }
    
} catch (Exception $e) {
    echo "❌ ERROR: " . $e->getMessage() . "\n";
    exit(1);
}
?>
