@echo off
title VNNews CMS - Pure PHP Launcher
cd /d "%~dp0"

echo ==================================================
echo   VNNews CMS - Ban PHP Thuan (Khong can Laravel)
echo ==================================================
echo.

set "PHP_BIN="
if exist "C:\xampp\php\php.exe" set "PHP_BIN=C:\xampp\php\php.exe"
if not defined PHP_BIN if exist "D:\xampp\php\php.exe" set "PHP_BIN=D:\xampp\php\php.exe"
if not defined PHP_BIN (
    for /f "delims=" %%i in ('where php 2^>nul') do set "PHP_BIN=%%i"
)

if not defined PHP_BIN (
    echo [LOI] Khong tim thay PHP! Hay cai XAMPP tai C:\xampp hoac them php vao PATH.
    pause
    exit /b 1
)

echo [1/4] PHP tim thay: %PHP_BIN%

echo [2/4] Kiem tra MySQL cong 3306...
powershell -NoProfile -Command "try { $c = New-Object Net.Sockets.TcpClient('127.0.0.1', 3306); $c.Close(); exit 0 } catch { exit 1 }"
if errorlevel 1 (
    echo       MySQL chua chay. Dang khoi dong MySQL...
    if exist "C:\xampp\mysql\bin\mysqld.exe" (
        start "" /B "C:\xampp\mysql\bin\mysqld.exe" --defaults-file="C:\xampp\mysql\bin\my.ini"
    ) else if exist "D:\xampp\mysql\bin\mysqld.exe" (
        start "" /B "D:\xampp\mysql\bin\mysqld.exe" --defaults-file="D:\xampp\mysql\bin\my.ini"
    ) else (
        echo [CANH BAO] Khong tim thay mysqld.exe. Hay mo XAMPP Control Panel va Start MySQL.
    )
    timeout /t 4 /nobreak >nul
)

echo [3/4] Kiem tra database cms_tin_tuc...
"%PHP_BIN%" -r "try { $p=new PDO('mysql:host=127.0.0.1;port=3306;charset=utf8mb4','root',''); $r=$p->query(\"SHOW DATABASES LIKE 'cms_tin_tuc'\")->fetch(); if(!$r){ $sql=file_get_contents('database/schema.sql'); if($sql!==false){ $p->exec($sql); echo \"      Da tu dong tao va nap du lieu cms_tin_tuc!\n\"; } } else { echo \"      Database cms_tin_tuc da san sang.\n\"; } } catch(Exception $e){ echo \"[LOI DB] \".$e->getMessage().\"\n\"; }"

echo [4/4] Khoi dong Web Server tai http://127.0.0.1:8000 ...
echo       (Nhan Ctrl+C hoac dong cua so nay de tat server)
echo.
start "" "http://127.0.0.1:8000"
"%PHP_BIN%" -S 127.0.0.1:8000 router.php
pause