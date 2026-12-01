<?php
require_once("config/conexion.php");
/* Si ya inició sesión, va directo al inicio */
if (isset($_SESSION["usu_id"])) {
    header("Location: view/home/");
    exit;
}
?>
<!doctype html>
<html lang="es">

<head>

    <meta charset="utf-8">
    <title>Acceso | Mesa de Partes</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="Mesa de Partes virtual de Mesa de Partes - acceso de usuarios" name="description">
    <meta content="Marcos Villafuerte Fajardo" name="author">

    <!-- Sweet Alert-->
    <link href="assets/css/sweetalert2.min.css" rel="stylesheet" type="text/css">

    <!-- preloader css -->
    <link rel="stylesheet" href="assets/css/preloader.min-1.css" type="text/css">

    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min-1.css" id="bootstrap-style" rel="stylesheet" type="text/css">
    <!-- Icons Css -->
    <link href="assets/css/icons.min-1.css" rel="stylesheet" type="text/css">
    <!-- App Css-->
    <link href="assets/css/app.min-1.css" id="app-style" rel="stylesheet" type="text/css">

</head>

<body>

    <!-- <body data-layout="horizontal"> -->
    <div class="auth-page">
        <div class="container-fluid p-0">
            <div class="row g-0">
                <div class="col-xxl-3 col-lg-4 col-md-5">
                    <div class="auth-full-page-content d-flex p-sm-5 p-4">
                        <div class="w-100">
                            <div class="d-flex flex-column h-100">
                                <div class="mb-4 mb-md-5 text-center">
                                    <a href="index.php" class="d-block auth-logo">
                                        <span class="logo-txt">Mesa de Partes</span>
                                    </a>
                                </div>
                                <div class="auth-content my-auto">
                                    <div class="text-center">
                                        <h5 class="mb-0">Bienvenido de nuevo !</h5>
                                        <p class="text-muted mt-2">Inicia sesión para continuar en la Mesa de Partes.</p>
                                    </div>
                                    <form id="login_form" class="custom-form mt-4 pt-2" novalidate>
                                        <div class="mb-3">
                                            <label for="usu_correo" class="form-label">Correo electrónico</label>
                                            <input type="email" class="form-control" id="usu_correo" name="usu_correo" placeholder="Ingrese el correo" autocomplete="email" required>
                                        </div>
                                        <div class="mb-4">
                                            <label for="usu_pass" class="form-label">Contraseña</label>
                                            <div class="input-group auth-pass-inputgroup">
                                                <input type="password" class="form-control" id="usu_pass" name="usu_pass" placeholder="Ingrese contraseña" autocomplete="current-password" aria-label="Contraseña" aria-describedby="password-addon" required>
                                                <button class="btn btn-light shadow-none ms-0" type="button" id="password-addon" aria-label="Mostrar contraseña"><i class="mdi mdi-eye-outline"></i></button>
                                            </div>
                                        </div>
                                        <div class="mb-3">
                                            <button class="btn btn-primary w-100 waves-effect waves-light" type="submit">Acceder</button>
                                        </div>
                                    </form>

                                    <!-- <div class="mt-4 pt-2 text-center">
                                        <div class="signin-other-title">
                                            <h5 class="font-size-14 mb-3 text-muted fw-medium">- Acceder con -</h5>
                                        </div>

                                        <ul class="list-inline mb-0">
                                            <li class="list-inline-item">
                                                <a href="javascript:void()" class="social-list-item bg-primary text-white border-primary">
                                                    <i class="mdi mdi-facebook"></i>
                                                </a>
                                            </li>
                                            <li class="list-inline-item">
                                                <a href="javascript:void()" class="social-list-item bg-info text-white border-info">
                                                    <i class="mdi mdi-twitter"></i>
                                                </a>
                                            </li>
                                            <li class="list-inline-item">
                                                <a href="javascript:void()" class="social-list-item bg-danger text-white border-danger">
                                                    <i class="mdi mdi-google"></i>
                                                </a>
                                            </li>
                                        </ul>
                                    </div> -->

                                    <div class="mt-5 text-center">
                                        <p class="text-muted mb-0">¿No tienes una cuenta? <a href="view/registro/" class="text-primary fw-semibold"> Registrate ahora </a> </p>
                                    </div>
                                </div>
                                <div class="mt-4 mt-md-5 text-center">
                                    <p class="mb-0">© <script>
                                            document.write(new Date().getFullYear())
                                        </script> Marcos . Yova</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- end auth full page content -->
                </div>
                <!-- end col -->
                <div class="col-xxl-9 col-lg-8 col-md-7">
                    <div class="auth-bg pt-md-5 p-4 d-flex">
                        <div class="bg-overlay bg-primary"></div>
                        <ul class="bg-bubbles">
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                            <li></li>
                        </ul>
                        <!-- end bubble effect -->
                        <div class="row justify-content-center align-items-center">
                            <div class="col-xl-7">
                                <div class="p-0 p-sm-4 px-xl-0">
                                    <div id="reviewcarouselIndicators" class="carousel slide" data-bs-ride="carousel">
                                        <div class="carousel-indicators carousel-indicators-rounded justify-content-start ms-0 mb-0">
                                            <button type="button" data-bs-target="#reviewcarouselIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
                                            <button type="button" data-bs-target="#reviewcarouselIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
                                            <button type="button" data-bs-target="#reviewcarouselIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
                                        </div>
                                        <!-- end carouselIndicators -->
                                        <div class="carousel-inner">
                                            <div class="carousel-item active">
                                                <div class="testi-contain text-white">
                                                    <i class="bx bxs-quote-alt-left text-success display-6"></i>

                                                    <h4 class="mt-4 fw-medium lh-base text-white">"Nuestro compromiso es construir rutas que unan distancias, llevando en cada trayecto el valor del esfuerzo, la confianza y el respeto por quienes nos esperan."
                                                    </h4>
                                                    <div class="mt-4 pt-3 pb-5">
                                                        <div class="d-flex align-items-start">
                                                            <div class="flex-shrink-0 avatar-md">
                                                                <span class="avatar-title rounded-circle bg-white text-primary font-size-24"><i class="mdi mdi-account-tie"></i></span>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3 mb-4">
                                                                <h5 class="font-size-18 text-white">Gerencia General</h5>
                                                                <p class="mb-0 text-white-50">Mesa de Partes</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="carousel-item">
                                                <div class="testi-contain text-white">
                                                    <i class="bx bxs-quote-alt-left text-success display-6"></i>

                                                    <h4 class="mt-4 fw-medium lh-base text-white">"Nuestra labor va más allá del transporte: es entrelazar historias, acercar caminos y ser parte del movimiento que impulsa el crecimiento de cada comunidad."</h4>
                                                    <div class="mt-4 pt-3 pb-5">
                                                        <div class="d-flex align-items-start">
                                                            <div class="flex-shrink-0 avatar-md">
                                                                <span class="avatar-title rounded-circle bg-white text-primary font-size-24"><i class="mdi mdi-truck-fast-outline"></i></span>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3 mb-4">
                                                                <h5 class="font-size-18 text-white">Área de Operaciones</h5>
                                                                <p class="mb-0 text-white-50">Mesa de Partes</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="carousel-item">
                                                <div class="testi-contain text-white">
                                                    <i class="bx bxs-quote-alt-left text-success display-6"></i>

                                                    <h4 class="mt-4 fw-medium lh-base text-white">"En cada entrega llevamos más que productos: llevamos sueños, trabajo y la convicción de que conectar al mundo es también cuidar de su esencia y su gente."</h4>
                                                    <div class="mt-4 pt-3 pb-5">
                                                        <div class="d-flex align-items-start">
                                                            <div class="flex-shrink-0 avatar-md">
                                                                <span class="avatar-title rounded-circle bg-white text-primary font-size-24"><i class="mdi mdi-headset"></i></span>
                                                            </div>
                                                            <div class="flex-grow-1 ms-3 mb-4">
                                                                <h5 class="font-size-18 text-white">Atención al Cliente</h5>
                                                                <p class="mb-0 text-white-50">Mesa de Partes</p>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end carousel-inner -->
                                    </div>
                                    <!-- end review carousel -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- end col -->
            </div>
            <!-- end row -->
        </div>
        <!-- end container fluid -->
    </div>


    <!-- JAVASCRIPT -->
    <script src="assets/js/jquery.min-1.js"></script>
    <script src="assets/js/bootstrap.bundle.min-1.js"></script>
    <script src="assets/js/metisMenu.min-1.js"></script>
    <script src="assets/js/simplebar.min-1.js"></script>
    <script src="assets/js/waves.min-1.js"></script>
    <script src="assets/js/feather.min-1.js"></script>
    <!-- pace js -->
    <script src="assets/js/pace.min-1.js"></script>
    <!-- password addon init -->
    <script src="assets/js/pass-addon.init-1.js"></script>
    <!-- Sweet Alerts js -->
    <script src="assets/js/sweetalert2.min.js"></script>
    <!-- validator JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/validator/13.6.0/validator.min.js"></script>

    <script src="view/acceso/acceso.js"></script>

</body>

</html>