function init() {
    /* Escucha el envío del formulario de acceso */
    $("#login_form").on("submit", function (e) {
        e.preventDefault();
        acceder();
    });
}

function acceder() {
    var correo = $("#usu_correo").val().trim();
    var pass = $("#usu_pass").val();

    if (!validator.isEmail(correo) || pass.length === 0) {
        Swal.fire({
            title: "Acceso",
            text: "Ingrese un correo válido y su contraseña.",
            icon: "warning",
            confirmButtonColor: "#5156be",
        });
        return;
    }

    $.ajax({
        url: "controller/usuario.php?op=acceso",
        type: "POST",
        data: { usu_correo: correo, usu_pass: pass },
        success: function (datos) {
            if (datos == 1) {
                window.location.href = "view/home/";
            } else {
                Swal.fire({
                    title: "Acceso",
                    text: "Correo o contraseña incorrectos.",
                    icon: "error",
                    confirmButtonColor: "#5156be",
                });
            }
        },
        error: function () {
            Swal.fire({
                title: "Acceso",
                text: "No se pudo conectar con el servidor. Inténtelo más tarde.",
                icon: "error",
                confirmButtonColor: "#5156be",
            });
        },
    });
}

init();
