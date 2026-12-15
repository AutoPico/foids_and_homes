document.addEventListener('DOMContentLoaded', function () {
    var visor = document.querySelector('.visor-foto');
    if (!visor || typeof visor.showModal !== 'function') {
        return;
    }

    var imagenVisor = visor.querySelector('img');
    var cerrarVisor = visor.querySelector('.cerrar-visor');

    document.querySelectorAll('.abrir-foto').forEach(function (boton) {
        boton.addEventListener('click', function () {
            imagenVisor.src = boton.dataset.foto;
            imagenVisor.alt = boton.dataset.alt;
            visor.showModal();
        });
    });

    cerrarVisor.addEventListener('click', function () {
        visor.close();
    });

    visor.addEventListener('click', function (evento) {
        if (evento.target === visor) {
            visor.close();
        }
    });
});
