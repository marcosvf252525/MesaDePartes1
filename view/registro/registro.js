var timerInterval;

function init() {
    /* Escucha el envío del formulario */
    $("#mnt_form").on("submit", function (e) {
        e.preventDefault();
        if (isFormValid()) {
            /* Si es válido, envía los datos */
            registrar();
        } else {
            /* Si no es válido, muestra los mensajes de error */
            displayValidationMessages();
        }
    });
}

function isFormValid() {
    /* Valida cada campo con validator.js (el servidor vuelve a validar todo) */
    var correoOk = validateEmail();
    var nombreOk = validateText("usu_nomape");
    var passOk = validatePassword();
    var coincideOk = validatePasswordMatch();
    return correoOk && nombreOk && passOk && coincideOk;
}

function validateEmail() {
    var email = $("#usu_correo").val().trim();
    var isValid = validator.isEmail(email);

    displayErrorMessage("#usu_correo", isValid, "Ingrese un correo electrónico válido.");

    return isValid;
}

function validateText(fieldId) {
    var value = $("#" + fieldId).val().trim();
    var isValid = validator.isLength(value, { min: 1, max: 150 });

    displayErrorMessage("#" + fieldId, isValid, "Este campo es obligatorio.");

    return isValid;
}

function validatePassword() {
    var password = $("#usu_pass").val();
    var isValid = validator.isLength(password, { min: 8, max: 72 });

    displayErrorMessage("#usu_pass", isValid, "La contraseña debe tener entre 8 y 72 caracteres.");

    return isValid;
}

function validatePasswordMatch() {
    var password = $("#usu_pass").val();
    var confirmPassword = $("#usu_pass_confir").val();
    var isValid = confirmPassword.length > 0 && validator.equals(password, confirmPassword);

    displayErrorMessage("#usu_pass_confir", isValid, "Las contraseñas no coinciden.");

    return isValid;
}

function displayErrorMessage(fieldSelector, isValid, message) {
    /* Busca el contenedor de error debajo del campo y actualiza su texto */
    var errorField = $(fieldSelector).next(".validation-error");
    errorField.text(isValid ? "" : message);
    errorField.toggleClass("text-danger", !isValid);
}

function displayValidationMessages() {
    validateEmail();
    validateText("usu_nomape");
    validatePassword();
    validatePasswordMatch();
}

function registrar() {
    var formData = new FormData($("#mnt_form")[0]);
    $.ajax({
        url: "../../controller/usuario.php?op=registrar",
        type: "POST",
        data: formData,
        contentType: false,
        processData: false,
        success: function (datos) {
            if (datos == 1) {
                Swal.fire({
                    title: "Registro",
                    html: "Se registró correctamente. Redireccionando al inicio de sesión en <b>5</b> segundos.",
                    icon: "success",
                    confirmButtonColor: "#5156be",
                    timer: 5000,
                    timerProgressBar: true,
                    didOpen: function () {
                        Swal.showLoading();
                        timerInterval = setInterval(function () {
                            var content = Swal.getHtmlContainer();
                            if (!content) return;
                            var countdownElement = content.querySelector("b");
                            if (countdownElement) {
                                countdownElement.textContent = Math.ceil(Swal.getTimerLeft() / 1000);
                            }
                        }, 100);
                    },
                    didClose: function () {
                        clearInterval(timerInterval);
                        window.location.href = "../../index.php";
                    },
                });
            } else if (datos == 0) {
                Swal.fire({
                    title: "Registro",
                    text: "El correo electrónico ya está registrado.",
                    icon: "error",
                    confirmButtonColor: "#5156be",
                });
            } else {
                Swal.fire({
                    title: "Registro",
                    text: "Revise los datos ingresados.",
                    icon: "warning",
                    confirmButtonColor: "#5156be",
                });
            }
        },
        error: function () {
            Swal.fire({
                title: "Registro",
                text: "No se pudo conectar con el servidor. Inténtelo más tarde.",
                icon: "error",
                confirmButtonColor: "#5156be",
            });
        },
    });
}

init();
