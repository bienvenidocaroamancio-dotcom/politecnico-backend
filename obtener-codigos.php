<?php
/**
 * Script para obtener códigos de acceso de estudiantes
 * Para acceder al boletín de calificaciones
 */

header('Content-Type: text/html; charset=utf-8');

// Incluir configuración de base de datos
require_once('config/database.php');

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    echo "<h2 style='color: red;'>❌ Error: No se pudo conectar a la base de datos</h2>";
    exit();
}

try {
    // Obtener todos los estudiantes activos con sus códigos
    $query = "SELECT id, nombres, apellidos, cedula, codigo, grado, seccion 
              FROM estudiantes 
              WHERE activo = 1 AND codigo IS NOT NULL
              ORDER BY grado, seccion, apellidos, nombres";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $estudiantes = $stmt->fetchAll();
    
    if (empty($estudiantes)) {
        echo "<h2 style='color: orange;'>⚠️ No hay estudiantes registrados con códigos aún</h2>";
        exit();
    }
    
    // Mostrar tabla con códigos
    ?>
    <!DOCTYPE html>
    <html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Códigos de Cada Estudiante</title>
        <style>
            body {
                font-family: Arial, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                padding: 20px;
            }
            
            .container {
                max-width: 1200px;
                margin: 0 auto;
                background: white;
                border-radius: 15px;
                padding: 30px;
                box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            }
            
            h1 {
                color: #333;
                text-align: center;
                margin-bottom: 30px;
            }
            
            .filtro {
                margin-bottom: 20px;
                display: flex;
                gap: 10px;
            }
            
            .filtro input, .filtro select {
                padding: 10px;
                border: 2px solid #ddd;
                border-radius: 8px;
                font-size: 14px;
            }
            
            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 20px;
            }
            
            th {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 15px;
                text-align: left;
                font-weight: 600;
            }
            
            td {
                padding: 12px 15px;
                border-bottom: 1px solid #eee;
            }
            
            tr:hover {
                background: #f5f5f5;
            }
            
            .codigo {
                background: #efe;
                padding: 8px 12px;
                border-radius: 5px;
                font-weight: 600;
                color: #333;
                font-family: 'Courier New', monospace;
            }
            
            .copiar-btn {
                background: #667eea;
                color: white;
                border: none;
                padding: 6px 12px;
                border-radius: 5px;
                cursor: pointer;
                font-size: 12px;
                transition: 0.3s;
            }
            
            .copiar-btn:hover {
                background: #764ba2;
            }
            
            .info {
                background: #efe;
                border-left: 4px solid #3c3;
                padding: 15px;
                margin-bottom: 20px;
                border-radius: 5px;
                color: #3c3;
            }
            
            .total {
                text-align: right;
                margin-top: 20px;
                font-weight: 600;
                color: #667eea;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>✓ Códigos de Acceso al Boletín de Calificaciones</h1>
            
            <div class="info">
                <strong>ℹ️ Instrucciones:</strong> Los estudiantes deben ingresar su código en el formulario "Ver Mi Boletín" para acceder a sus calificaciones. 
                <br/>Haz clic en "Copiar" para copiar rápidamente el código.
            </div>
            
            <div class="filtro">
                <input type="text" id="buscar" placeholder="🔍 Buscar por nombre o cédula...">
                <select id="filtroGrado">
                    <option value="">- Ver todos los grados -</option>
                    <option value="1ro">1ro</option>
                    <option value="2do">2do</option>
                    <option value="3ro">3ro</option>
                    <option value="4to">4to</option>
                    <option value="5to">5to</option>
                    <option value="6to">6to</option>
                </select>
            </div>
            
            <table id="tablaEstudiantes">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nombre Completo</th>
                        <th>Cédula</th>
                        <th>Grado</th>
                        <th>Sección</th>
                        <th>Código de Acceso</th>
                        <th>Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $contador = 1;
                    foreach ($estudiantes as $est): 
                    ?>
                    <tr class="fila-estudiante" data-grado="<?php echo $est['grado']; ?>" data-texto="<?php echo strtolower($est['nombres'] . ' ' . $est['apellidos'] . ' ' . $est['cedula']); ?>">
                        <td><?php echo $contador++; ?></td>
                        <td><?php echo htmlspecialchars($est['nombres'] . ' ' . $est['apellidos']); ?></td>
                        <td><strong><?php echo htmlspecialchars($est['cedula']); ?></strong></td>
                        <td><?php echo htmlspecialchars($est['grado']); ?></td>
                        <td><?php echo htmlspecialchars($est['seccion']); ?></td>
                        <td>
                            <span class="codigo" data-code="<?php echo htmlspecialchars($est['codigo']); ?>">
                                <?php echo htmlspecialchars($est['codigo']); ?>
                            </span>
                        </td>
                        <td>
                            <button class="copiar-btn" onclick="copiarCodigo('<?php echo htmlspecialchars($est['codigo']); ?>')">
                                📋 Copiar
                            </button>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            
            <div class="total">
                📊 Total de estudiantes: <?php echo count($estudiantes); ?>
            </div>
        </div>
        
        <script>
            function copiarCodigo(codigo) {
                navigator.clipboard.writeText(codigo).then(() => {
                    alert('✓ Código copiado: ' + codigo);
                }).catch(err => {
                    alert('Error al copiar: ' + err);
                });
            }
            
            // Filtrar por búsqueda
            document.getElementById('buscar').addEventListener('keyup', filtrarTabla);
            document.getElementById('filtroGrado').addEventListener('change', filtrarTabla);
            
            function filtrarTabla() {
                const busqueda = document.getElementById('buscar').value.toLowerCase();
                const filtroGrado = document.getElementById('filtroGrado').value;
                const filas = document.querySelectorAll('.fila-estudiante');
                
                filas.forEach(fila => {
                    const texto = fila.getAttribute('data-texto');
                    const grado = fila.getAttribute('data-grado');
                    
                    const coincideBusqueda = texto.includes(busqueda);
                    const coincideGrado = !filtroGrado || grado === filtroGrado;
                    
                    fila.style.display = (coincideBusqueda && coincideGrado) ? '' : 'none';
                });
            }
        </script>
    </body>
    </html>
    <?php
    
} catch(Exception $e) {
    echo "<h2 style='color: red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</h2>";
}
?>
