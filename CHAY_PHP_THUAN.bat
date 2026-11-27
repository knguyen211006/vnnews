@echo off
setlocal EnableExtensions
title VNNews CMS - Pure PHP Launcher (Multi-Version)
cd /d "%~dp0"

echo ========================================================
echo   VNNews CMS - Pure PHP Launcher (PHP 5.4 / 7.x / 8.x)
echo ========================================================
echo.

REM --------------------------------------------------------
REM [1/5] Auto-detect compatible PHP (>= 5.4.0)
REM --------------------------------------------------------
set "PHP_BIN="
set "PHP_DIR="
set "PHP_VER="
set "OLD_PHP_FOUND="
set "OLD_PHP_VER="

REM 1. Check PHP in PATH (built-in cmd.exe lookup, works on Win XP/7/8/10/11)
for %%P in (php.exe) do if not "%%~$PATH:P"=="" call :try_php "%%~$PATH:P"

REM 2. Check XAMPP, Laragon, WAMP, MAMP, standalone PHP across drives C..F
for %%D in (C D E F) do (
    if not defined PHP_BIN if exist "%%D:\" (
        call :try_php "%%D:\xampp\php\php.exe"
        for /f "delims=" %%X in ('dir /b /ad /o-n "%%D:\xampp*" 2^>nul') do (
            call :try_php "%%D:\%%X\php\php.exe"
        )
        call :scan_php_root "%%D:\laragon\bin\php"
        call :scan_php_root "%%D:\wamp64\bin\php"
        call :scan_php_root "%%D:\wamp\bin\php"
        call :scan_php_root "%%D:\MAMP\bin\php"
        call :scan_php_root "%%D:\tools"
        call :try_php "%%D:\php\php.exe"
    )
)

REM 3. Check user-level installs (Scoop / Herd)
if not defined PHP_BIN call :try_php "%USERPROFILE%\scoop\apps\php\current\php.exe"
if not defined PHP_BIN call :try_php "%USERPROFILE%\scoop\shims\php.exe"
if not defined PHP_BIN call :scan_php_root "%USERPROFILE%\.config\herd\bin"

if not defined PHP_BIN (
    if defined OLD_PHP_FOUND (
        echo [LOI] Tim thay PHP %OLD_PHP_VER% tai: %OLD_PHP_FOUND%
        echo       Phien ban PHP nay qua cu ^(< 5.4^), khong ho tro Built-in Web Server ^(-S^).
        echo       Vui long cai XAMPP/Laragon ^(PHP 5.4 tro len^) hoac chay qua Apache.
    ) else (
        echo [LOI] Khong tim thay PHP tren may!
        echo       Hay cai XAMPP ^(C:\xampp^), Laragon ^(C:\laragon^), WAMP hoac them php.exe vao PATH.
    )
    echo.
    pause
    exit /b 1
)

echo [1/5] PHP tuong thich: %PHP_BIN% ^(PHP %PHP_VER%^)

REM --------------------------------------------------------
REM [2/5] Auto-adapt PHP extensions (pdo_mysql, mbstring, openssl)
REM --------------------------------------------------------
set "PHP_FLAGS="
set "NEED_EXT_DIR=0"

"%PHP_BIN%" core\bootstrap_cli.php check-ext pdo_mysql >nul 2>&1
if errorlevel 1 (
    if exist "%PHP_DIR%\ext\php_pdo_mysql.dll" (
        set "NEED_EXT_DIR=1"
        set "PHP_FLAGS=%PHP_FLAGS% -d extension=php_pdo_mysql.dll"
    )
)

"%PHP_BIN%" core\bootstrap_cli.php check-ext mbstring >nul 2>&1
if errorlevel 1 (
    if exist "%PHP_DIR%\ext\php_mbstring.dll" (
        set "NEED_EXT_DIR=1"
        set "PHP_FLAGS=%PHP_FLAGS% -d extension=php_mbstring.dll"
    )
)

"%PHP_BIN%" core\bootstrap_cli.php check-ext openssl >nul 2>&1
if errorlevel 1 (
    if exist "%PHP_DIR%\ext\php_openssl.dll" (
        set "NEED_EXT_DIR=1"
        set "PHP_FLAGS=%PHP_FLAGS% -d extension=php_openssl.dll"
    )
)

if "%NEED_EXT_DIR%"=="1" (
    set "PHP_FLAGS=-d extension_dir="%PHP_DIR%\ext"%PHP_FLAGS%"
    echo [2/5] Da tu dong nap bo sung extension tu "%PHP_DIR%\ext".
) else (
    echo [2/5] PHP extensions san sang.
)

"%PHP_BIN%" %PHP_FLAGS% core\bootstrap_cli.php check-ext pdo_mysql >nul 2>&1
if errorlevel 1 (
    echo [CANH BAO] Chua nap duoc extension pdo_mysql. Hay mo file php.ini va bat pdo_mysql.
)

REM --------------------------------------------------------
REM [3/5] Check and auto-start MySQL/MariaDB (No PowerShell needed)
REM --------------------------------------------------------
set "DB_HOST=127.0.0.1"
set "DB_PORT="
set "DB_DATABASE=cms_tin_tuc"

echo [3/5] Kiem tra MySQL/MariaDB...
for %%P in (3306 3307 3308) do call :check_running_mysql %%P

if defined DB_PORT (
    echo       MySQL dang chay tai cong %DB_PORT%.
    goto :mysql_ready
)

echo       MySQL chua chay. Dang tim va khoi dong MySQL...
set "MYSQLD_BIN="
set "MYSQL_INI="

for %%D in (C D E F) do (
    if not defined MYSQLD_BIN if exist "%%D:\" (
        call :try_mysqld "%%D:\xampp\mysql\bin\mysqld.exe" "%%D:\xampp\mysql\bin\my.ini"
        for /f "delims=" %%X in ('dir /b /ad /o-n "%%D:\xampp*" 2^>nul') do (
            call :try_mysqld "%%D:\%%X\mysql\bin\mysqld.exe" "%%D:\%%X\mysql\bin\my.ini"
        )
        call :scan_mysql_root "%%D:\laragon\bin\mysql"
        call :scan_mysql_root "%%D:\wamp64\bin\mysql"
        call :scan_mysql_root "%%D:\wamp64\bin\mariadb"
        call :scan_mysql_root "%%D:\wamp\bin\mysql"
        call :scan_mysql_root "%%D:\wamp\bin\mariadb"
        call :try_mysqld "%%D:\MAMP\bin\mysql\bin\mysqld.exe" ""
    )
)

if not defined MYSQLD_BIN (
    for %%M in (mysqld.exe) do if not "%%~$PATH:M"=="" call :try_mysqld "%%~$PATH:M" ""
)

set "TARGET_DB_PORT=3306"
if defined MYSQL_INI (
    for /f "delims=" %%P in ('""%PHP_BIN%" core\bootstrap_cli.php detect-myini-port "%MYSQL_INI%" 2>nul"') do set "TARGET_DB_PORT=%%P"
)

if defined MYSQLD_BIN (
    echo       Khoi chay: %MYSQLD_BIN%
    if defined MYSQL_INI (
        start "" /B "%MYSQLD_BIN%" --defaults-file="%MYSQL_INI%"
    ) else (
        start "" /B "%MYSQLD_BIN%"
    )
) else (
    echo       Thu khoi dong Windows Service MySQL/MariaDB...
    for %%S in (MySQL MySQL80 MySQL57 MariaDB wampmysqld64 wampmysqld wampmariadb64) do (
        net start %%S >nul 2>&1
    )
)

REM Wait up to 15 seconds (1s interval, works on slow HDD and all Windows versions)
set "WAIT_COUNT=0"
:wait_mysql_loop
"%PHP_BIN%" core\bootstrap_cli.php check-port 127.0.0.1 %TARGET_DB_PORT% >nul 2>&1
if not errorlevel 1 (
    set "DB_PORT=%TARGET_DB_PORT%"
    echo       MySQL da khoi dong thanh cong tai cong %TARGET_DB_PORT%!
    goto :mysql_ready
)
set /a WAIT_COUNT+=1
if %WAIT_COUNT% GEQ 15 goto :mysql_wait_done
"%PHP_BIN%" core\bootstrap_cli.php sleep 1 >nul 2>&1
goto :wait_mysql_loop

:mysql_wait_done
for %%P in (3306 3307 3308) do call :check_running_mysql %%P
if not defined DB_PORT (
    set "DB_PORT=%TARGET_DB_PORT%"
    echo [CANH BAO] Chua ket noi duoc MySQL sau 15 giay ^(cong %TARGET_DB_PORT%^).
    echo            Hay mo XAMPP/Laragon/WAMP Control Panel va Start MySQL thu cong.
)

:mysql_ready

REM --------------------------------------------------------
REM [4/5] Verify / Auto-import Database (MySQL 5.5..8.x & MariaDB)
REM --------------------------------------------------------
echo [4/5] Kiem tra va khoi tao database %DB_DATABASE%...
"%PHP_BIN%" %PHP_FLAGS% core\bootstrap_cli.php setup-db
if errorlevel 1 (
    echo [CANH BAO] Khong the tu dong nap database. Kiem tra lai MySQL truoc khi su dung.
)

REM --------------------------------------------------------
REM [5/5] Auto-select free port (8000+) & Start Built-in Server
REM --------------------------------------------------------
set "APP_PORT=8000"
for /f "delims=" %%P in ('""%PHP_BIN%" core\bootstrap_cli.php find-free-port 8000 2>nul"') do set "APP_PORT=%%P"

echo [5/5] Khoi dong Web Server tai http://127.0.0.1:%APP_PORT% ...
echo       PHP: %PHP_VER% ^| MySQL port: %DB_PORT% ^| DB: %DB_DATABASE%
echo       (Nhan Ctrl+C hoac dong cua so nay de tat server)
echo.

if /i "%~1"=="--check" (
    echo [OK] Che do kiem tra ^(--check^) hoan tat. Moi thu da san sang!
    exit /b 0
)

REM Wait until built-in server is listening, then open browser cleanly
start "" /B "%PHP_BIN%" core\bootstrap_cli.php open-browser 127.0.0.1 %APP_PORT%

"%PHP_BIN%" %PHP_FLAGS% -S 127.0.0.1:%APP_PORT% router.php
echo.
pause
exit /b 0

REM ========================================================
REM Subroutines
REM ========================================================

:try_php
if defined PHP_BIN goto :eof
if "%~1"=="" goto :eof
if not exist "%~1" goto :eof
set "_CAND_VER="
for /f "delims=" %%V in ('""%~1" core\bootstrap_cli.php version-ok 2>nul"') do set "_CAND_VER=%%V"
"%~1" core\bootstrap_cli.php version-ok >nul 2>&1
if errorlevel 1 (
    if not defined OLD_PHP_FOUND (
        set "OLD_PHP_FOUND=%~1"
        set "OLD_PHP_VER=%_CAND_VER%"
    )
    goto :eof
)
set "PHP_BIN=%~1"
set "PHP_DIR=%~dp1"
if "%PHP_DIR:~-1%"=="\" set "PHP_DIR=%PHP_DIR:~0,-1%"
set "PHP_VER=%_CAND_VER%"
goto :eof

:scan_php_root
if defined PHP_BIN goto :eof
if "%~1"=="" goto :eof
if not exist "%~1" goto :eof
for /f "delims=" %%V in ('dir /b /ad /o-n "%~1\php*" 2^>nul') do (
    call :try_php "%~1\%%V\php.exe"
)
goto :eof

:check_running_mysql
if defined DB_PORT goto :eof
"%PHP_BIN%" core\bootstrap_cli.php check-port 127.0.0.1 %~1 >nul 2>&1
if not errorlevel 1 set "DB_PORT=%~1"
goto :eof

:try_mysqld
if defined MYSQLD_BIN goto :eof
if "%~1"=="" goto :eof
if not exist "%~1" goto :eof
set "MYSQLD_BIN=%~1"
if not "%~2"=="" if exist "%~2" set "MYSQL_INI=%~2"
goto :eof

:scan_mysql_root
if defined MYSQLD_BIN goto :eof
if "%~1"=="" goto :eof
if not exist "%~1" goto :eof
for /f "delims=" %%V in ('dir /b /ad /o-n "%~1" 2^>nul') do (
    if exist "%~1\%%V\bin\mysqld.exe" (
        if exist "%~1\%%V\my.ini" (
            call :try_mysqld "%~1\%%V\bin\mysqld.exe" "%~1\%%V\my.ini"
        ) else if exist "%~1\%%V\bin\my.ini" (
            call :try_mysqld "%~1\%%V\bin\mysqld.exe" "%~1\%%V\bin\my.ini"
        ) else (
            call :try_mysqld "%~1\%%V\bin\mysqld.exe" ""
        )
    )
)
goto :eof
