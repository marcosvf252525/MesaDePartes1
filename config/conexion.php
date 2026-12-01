<?php

/* Inicia la sesión con cookies protegidas (no accesibles desde JavaScript ni enviadas desde otros sitios) */
if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

/* Clase base que entrega la conexión a la base de datos */
class Conectar
{
    /* Conexión PDO compartida por los modelos */
    protected $dbh;

    /* Lee config.php (credenciales locales, fuera del repositorio) o, si no existe, config.example.php */
    private static function config()
    {
        $archivo = __DIR__ . '/config.php';
        if (!file_exists($archivo)) {
            $archivo = __DIR__ . '/config.example.php';
        }
        return require $archivo;
    }

    /* Abre la conexión con la base de datos */
    protected function conexion()
    {
        $cfg = self::config();

        try {
            $dsn = "mysql:host={$cfg['db_host']};dbname={$cfg['db_name']};charset=utf8mb4";
            $this->dbh = new PDO($dsn, $cfg['db_user'], $cfg['db_pass'], [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
            return $this->dbh;
        } catch (PDOException $e) {
            /* El detalle técnico va al log del servidor; al usuario solo se le muestra un mensaje genérico */
            error_log('Error de conexión a la BD: ' . $e->getMessage());
            http_response_code(500);
            exit('No se pudo conectar con la base de datos. Inténtalo más tarde.');
        }
    }
}
