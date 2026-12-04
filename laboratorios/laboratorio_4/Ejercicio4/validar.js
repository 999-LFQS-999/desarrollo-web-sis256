// validar.js

// Casos de prueba por regex (3 por campo):
// nombre:   válido="Ana López", inválido="Al", límite="Ana" (exacto 3 chars)
// email:    válido="ana@ejemplo.com", inválido="noesunemail", límite="a@b.co"
// pass:     válido="Abc12345", inválido="sololetras", límite="Abc1234" (7 chars, falla)
// telefono: válido="71234567", inválido="12345678", límite="67890123"
// fecha:    válido="01/01/2024", inválido="2024-01-01", límite="1/1/24"

var reglas = {
    nombre:   /^[a-zA-ZáéíóúÁÉÍÓÚ\s]{3,50}$/,
    email:    /[\w-.]{3,}@([\w-]{2,}\.)+[\w-]{2,4}/,
    pass:     /(?!^[0-9]*$)(?!^[a-zA-Z]*$)^([a-zA-Z0-9]{8,10})$/,
    telefono: /^[67]\d{7}$/,
    fecha:    /^\d{1,2}\/\d{1,2}\/\d{2,4}$/
};

function validarCampo(id, regex, msg) {
    var campo = document.getElementById(id);
    var error = document.getElementById('err_' + id);
    if (!regex.test(campo.value.trim())) {
        campo.style.borderColor = '#DC2626';   // rojo
        error.textContent = msg;
        error.style.display = 'block';
        return false;
    }
    campo.style.borderColor = '#16A34A';       // verde
    error.style.display = 'none';
    return true;
}

// Validación en blur (campo por campo)
document.getElementById('nombre').addEventListener('blur', function () {
    validarCampo('nombre', reglas.nombre, 'Mínimo 3 caracteres');
});

document.getElementById('email').addEventListener('blur', function () {
    validarCampo('email', reglas.email, 'Formato de email inválido');
});

document.getElementById('pass').addEventListener('blur', function () {
    validarCampo('pass', reglas.pass, '8-10 caracteres, al menos 1 letra y 1 número');
});

document.getElementById('telefono').addEventListener('blur', function () {
    validarCampo('telefono', reglas.telefono, 'Debe empezar en 6 o 7 y tener 8 dígitos');
});

document.getElementById('fecha').addEventListener('blur', function () {
    validarCampo('fecha', reglas.fecha, 'Formato inválido. Use DD/MM/AAAA');
});

// Validación al enviar el formulario
document.getElementById('miForm').addEventListener('submit', function (e) {
    e.preventDefault(); // evita recarga de página
    var ok =
        validarCampo('nombre',   reglas.nombre,   'Nombre inválido') &&
        validarCampo('email',    reglas.email,    'Email inválido') &&
        validarCampo('pass',     reglas.pass,     'Contraseña débil') &&
        validarCampo('telefono', reglas.telefono, 'Teléfono inválido') &&
        validarCampo('fecha',    reglas.fecha,    'Fecha inválida');
    if (ok) alert('Formulario válido. Enviando...');
});