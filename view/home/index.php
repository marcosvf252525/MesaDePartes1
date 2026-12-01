<?php
require_once("../../config/conexion.php");

/* Página protegida: sin sesión iniciada, vuelve al acceso */
if (!isset($_SESSION["usu_id"])) {
    header("Location: ../../index.php");
    exit;
}

/* Escapa los datos antes de mostrarlos (evita XSS) */
$nombre = htmlspecialchars($_SESSION["usu_nomape"], ENT_QUOTES, "UTF-8");
$correo = htmlspecialchars($_SESSION["usu_correo"], ENT_QUOTES, "UTF-8");
?>
<!doctype html>
<html lang="es">

<head>
    <meta charset="utf-8">
    <title>Inicio | Mesa de Partes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Mesa de Partes virtual" name="description">
    <meta content="Marcos Villafuerte Fajardo" name="author">

    <link href="../../assets/css/bootstrap.min.css" rel="stylesheet" type="text/css">
    <link href="../../assets/css/icons.min.css" rel="stylesheet" type="text/css">
    <link href="../../assets/css/app.min.css" rel="stylesheet" type="text/css">
</head>

<body class="bg-light">

    <nav class="navbar navbar-light bg-white border-bottom">
        <div class="container">
            <span class="navbar-brand d-flex align-items-center gap-2">
                <i class="mdi mdi-file-document-multiple-outline text-primary font-size-22"></i>
                <span class="fw-semibold">Mesa de Partes</span>
            </span>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted d-none d-sm-inline"><i class="mdi mdi-account-circle-outline me-1"></i><?= $nombre ?></span>
                <form method="post" action="../../controller/usuario.php?op=salir" class="m-0">
                    <button type="submit" class="btn btn-outline-danger btn-sm">
                        <i class="mdi mdi-logout me-1"></i>Cerrar sesión
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <main class="container py-4">
        <div class="mb-4">
            <h4 class="mb-1">Bienvenido, <?= $nombre ?></h4>
            <p class="text-muted mb-0">Sesión iniciada como <?= $correo ?></p>
        </div>

        <div class="card border border-primary">
            <div class="card-header bg-transparent border-primary">
                <h5 class="my-0 text-primary"><i class="mdi mdi-bullseye-arrow me-2"></i>Instrucciones para el registro en la Mesa de Partes</h5>
            </div>
            <div class="card-body">
                <p class="card-text">La Mesa de Partes virtual permite presentar documentos sin acudir a una oficina. Lea los pasos antes de registrar su trámite.</p>
                <h6 class="card-title">Paso 1: Datos del trámite</h6>
                <p class="card-text">Indique el tipo de trámite, el área de destino y una breve descripción de lo que solicita.</p>
                <h6 class="card-title">Paso 2: Documentos</h6>
                <p class="card-text">Adjunte sus documentos en formato PDF, legibles y firmados cuando corresponda.</p>
                <h6 class="card-title">Paso 3: Constancia</h6>
                <p class="card-text mb-0">Al enviar, recibirá un número de expediente para hacer el seguimiento de su trámite.</p>
            </div>
            <div class="card-footer bg-transparent text-muted small">
                <i class="mdi mdi-progress-wrench me-1"></i>El módulo de registro de trámites está en desarrollo.
            </div>
        </div>
    </main>

</body>

</html>
