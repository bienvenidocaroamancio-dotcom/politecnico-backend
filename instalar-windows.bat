@echo off
echo ============================================== 
echo Instalacion del Backend PHP + MySQL
echo Sistema de Calificaciones
echo ==============================================
echo.

REM Verificar si PHP esta instalado
php --version >nul 2>&1
if errorlevel 1 (
    echo ERROR: PHP no esta instalado
    echo.
    echo Descarga e instala PHP desde: https://windows.php.net/download/
    echo O instala XAMPP: https://www.apachefriends.org/
    pause
    exit /b 1
)

echo PHP encontrado
php --version
echo.

REM Ejecutar script de instalacion
echo Ejecutando instalacion...
echo.
php install.php

echo.
echo ==============================================
echo Instalacion completada
echo ==============================================
echo.
echo Proximos pasos:
echo 1. Inicia Apache y MySQL (XAMPP Control Panel)
echo 2. Abre http://localhost/backend-php/api/health
echo 3. Actualiza config-api.js con la URL correcta
echo.
pause
