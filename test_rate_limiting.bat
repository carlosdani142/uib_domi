@echo off
echo ========================================
echo TEST DE RATE LIMITING - UIB DOMI
echo ========================================
echo.

echo Configuracion:
echo - Maximo de intentos: 5
echo - Tiempo de bloqueo: 15 minutos
echo - Email de prueba: admin@uibdomi.com
echo.

echo ========================================
echo Iniciando prueba...
echo ========================================
echo.

REM Intento 1
echo [1/7] Intento 1 - Password incorrecto...
curl -X POST http://localhost/flash3/flash/api/admin/auth/login.php -H "Content-Type: application/json" -d "{\"email\":\"admin@uibdomi.com\",\"password\":\"wrong1\"}" -s
echo.
echo.
timeout /t 1 /nobreak >nul

REM Intento 2
echo [2/7] Intento 2 - Password incorrecto...
curl -X POST http://localhost/flash3/flash/api/admin/auth/login.php -H "Content-Type: application/json" -d "{\"email\":\"admin@uibdomi.com\",\"password\":\"wrong2\"}" -s
echo.
echo.
timeout /t 1 /nobreak >nul

REM Intento 3
echo [3/7] Intento 3 - Password incorrecto...
curl -X POST http://localhost/flash3/flash/api/admin/auth/login.php -H "Content-Type: application/json" -d "{\"email\":\"admin@uibdomi.com\",\"password\":\"wrong3\"}" -s
echo.
echo.
timeout /t 1 /nobreak >nul

REM Intento 4
echo [4/7] Intento 4 - Password incorrecto...
curl -X POST http://localhost/flash3/flash/api/admin/auth/login.php -H "Content-Type: application/json" -d "{\"email\":\"admin@uibdomi.com\",\"password\":\"wrong4\"}" -s
echo.
echo.
timeout /t 1 /nobreak >nul

REM Intento 5
echo [5/7] Intento 5 - Password incorrecto...
curl -X POST http://localhost/flash3/flash/api/admin/auth/login.php -H "Content-Type: application/json" -d "{\"email\":\"admin@uibdomi.com\",\"password\":\"wrong5\"}" -s
echo.
echo.
timeout /t 1 /nobreak >nul

REM Intento 6 - Deberia bloquearse
echo [6/7] Intento 6 - DEBERIA BLOQUEARSE AQUI...
curl -X POST http://localhost/flash3/flash/api/admin/auth/login.php -H "Content-Type: application/json" -d "{\"email\":\"admin@uibdomi.com\",\"password\":\"wrong6\"}" -s
echo.
echo.
timeout /t 1 /nobreak >nul

REM Intento 7 - Confirmacion de bloqueo
echo [7/7] Intento 7 - Confirmando bloqueo...
curl -X POST http://localhost/flash3/flash/api/admin/auth/login.php -H "Content-Type: application/json" -d "{\"email\":\"admin@uibdomi.com\",\"password\":\"wrong7\"}" -s
echo.
echo.

echo ========================================
echo Test completado!
echo ========================================
echo.
echo Si ves "Too many failed attempts" en los ultimos intentos,
echo el rate limiting esta funcionando correctamente.
echo.
pause
