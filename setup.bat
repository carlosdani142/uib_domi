@echo off
REM ============================================
REM Script de Configuración Rápida - UIB DOMI
REM ============================================

echo.
echo ========================================
echo   UIB DOMI - Configuracion XAMPP Local
echo ========================================
echo.

REM Verificar si .env ya existe
if exist ".env" (
    echo [!] El archivo .env ya existe.
    echo.
    choice /C SN /M "Deseas sobrescribirlo? (S=Si, N=No)"
    if errorlevel 2 goto skip_env
)

REM Copiar .env.example a .env
echo [+] Creando archivo .env...
copy .env.example .env >nul
if %errorlevel% equ 0 (
    echo [OK] Archivo .env creado exitosamente
) else (
    echo [ERROR] No se pudo crear el archivo .env
    pause
    exit /b 1
)

:skip_env
echo.
echo ========================================
echo   Configuracion Actual
echo ========================================
echo.
echo Base de Datos:
echo   Host: localhost
echo   Usuario: root
echo   Contraseña: (vacia)
echo   Base de Datos: uib_domi
echo.
echo URL del Proyecto:
echo   http://localhost/flash/
echo.
echo ========================================
echo   Proximos Pasos
echo ========================================
echo.
echo 1. Inicia XAMPP Control Panel
echo 2. Inicia Apache y MySQL
echo 3. Abre phpMyAdmin: http://localhost/phpmyadmin
echo 4. Crea la base de datos 'uib_domi'
echo 5. Importa: database\uibdomi_database.sql
echo 6. Accede a: http://localhost/flash/
echo.
echo [i] Ver README.md para instrucciones detalladas
echo.
pause
