<?php
/* Controlador de usuarios: registro, acceso y cierre de sesión */
require_once("../config/conexion.php");
require_once("../models/Usuario.php");

/* Solo se aceptan peticiones POST (evita acciones disparadas por simples enlaces) */
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit('Método no permitido');
}

header('Content-Type: text/plain; charset=utf-8');

$usuario = new Usuario();
$op = $_GET['op'] ?? '';

/*
 * Respuestas para las peticiones AJAX:
 *   1 = operación correcta
 *   0 = correo ya registrado (registro) o credenciales incorrectas (acceso)
 *   2 = datos inválidos
 */
switch ($op) {

    case 'registrar':
        $nomape = trim($_POST['usu_nomape'] ?? '');
        $correo = trim($_POST['usu_correo'] ?? '');
        $pass   = $_POST['usu_pass'] ?? '';
        $pass2  = $_POST['usu_pass_confir'] ?? '';

        /* Validación en el servidor: la del navegador se puede saltar */
        $valido = $nomape !== '' && strlen($nomape) <= 150
            && filter_var($correo, FILTER_VALIDATE_EMAIL) && strlen($correo) <= 150
            && strlen($pass) >= 8 && strlen($pass) <= 72
            && $pass === $pass2;

        if (!$valido) {
            echo '2';
            break;
        }

        if (count($usuario->get_usuario_correo($correo)) > 0) {
            echo '0';
            break;
        }

        try {
            $usuario->registrar_usuario($nomape, $correo, $pass);
            echo '1';
        } catch (PDOException $e) {
            /* 23000 = correo duplicado (dos registros simultáneos con el mismo correo) */
            if ($e->getCode() === '23000') {
                echo '0';
            } else {
                error_log('Error al registrar usuario: ' . $e->getMessage());
                http_response_code(500);
            }
        }
        break;

    case 'acceso':
        $correo = trim($_POST['usu_correo'] ?? '');
        $pass   = $_POST['usu_pass'] ?? '';

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL) || $pass === '') {
            echo '2';
            break;
        }

        $datos = $usuario->login($correo, $pass);
        if ($datos === null) {
            /* Mismo mensaje si el correo no existe o la contraseña es incorrecta: no revela qué correos están registrados */
            echo '0';
            break;
        }

        /* Nuevo identificador de sesión al iniciar sesión (evita la fijación de sesión) */
        session_regenerate_id(true);
        $_SESSION['usu_id']     = $datos['usu_id'];
        $_SESSION['usu_nomape'] = $datos['usu_nomape'];
        $_SESSION['usu_correo'] = $datos['usu_correo'];
        echo '1';
        break;

    case 'salir':
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $p = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
        }
        session_destroy();
        header('Location: ../index.php');
        exit;

    default:
        http_response_code(400);
        echo 'Operación no válida';
}
