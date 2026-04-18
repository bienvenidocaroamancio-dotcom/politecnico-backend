<?php
/**
 * Generar y actualizar credenciales correctas
 */

require_once 'config/database.php';

$password_plain = "Kadame67";
$password_hash = password_hash($password_plain, PASSWORD_BCRYPT);

echo "Contraseña: " . $password_plain . "\n";
echo "Hash: " . $password_hash . "\n\n";

$database = new Database();
$db = $database->getConnection();

if ($db) {
    // Actualizar docente
    $update_docente = "UPDATE docentes SET password_hash = :hash WHERE usuario = 'Franklin Santos'";
    $stmt = $db->prepare($update_docente);
    $stmt->bindParam(':hash', $password_hash);
    if ($stmt->execute()) {
        echo "✓ Docente actualizado\n";
    }
    
    // Actualizar administrador
    $update_admin = "UPDATE administradores SET password_hash = :hash WHERE usuario = 'Franklin Santos'";
    $stmt = $db->prepare($update_admin);
    $stmt->bindParam(':hash', $password_hash);
    if ($stmt->execute()) {
        echo "✓ Administrador actualizado\n";
    }
    
    echo "\nCredenciales correctas en BD.\n";
    echo "Usuario: Franklin Santos\n";
    echo "Contraseña: " . $password_plain . "\n";
} else {
    echo "Error: No se puede conectar a BD\n";
}
?>
