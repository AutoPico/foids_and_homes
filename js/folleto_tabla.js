"use strict";

/* Tabla con posibles costes de un folleto: se calcula aplicando las tarifas y se construye nodo a nodo. */
document.addEventListener("DOMContentLoaded", function () {
    const contenedor = document.getElementById("contenedor-tabla-costes");
    const boton = document.getElementById("btn-toggle-tabla");
    if (!contenedor || !boton) return;

    // Tarifas (ver tabla de tarifas de la página)
    const TARIFAS = {
        procesamiento: 10,
        bloquesPaginas: [
            { hasta: 4, precio: 2 },
            { hasta: 10, precio: 1.8 },
            { hasta: Infinity, precio: 1.6 }
        ],
        fotoColor: 0.5,
        fotoAltaResolucion: 0.2,
        fotosPorPagina: 3
    };
    const NUM_FILAS = 15;

    function costePaginas(paginas) {
        let coste = 0;
        let anterior = 0;
        for (const bloque of TARIFAS.bloquesPaginas) {
            const enBloque = Math.min(paginas, bloque.hasta) - anterior;
            if (enBloque > 0) coste += enBloque * bloque.precio;
            anterior = bloque.hasta;
        }
        return coste;
    }

    function calcularCoste(paginas, fotos, esColor, esAltaResolucion) {
        let coste = TARIFAS.procesamiento + costePaginas(paginas);
        if (esColor) coste += fotos * TARIFAS.fotoColor;
        if (esAltaResolucion) coste += fotos * TARIFAS.fotoAltaResolucion;
        return coste;
    }

    function formatearEuros(valor) {
        return `${valor.toFixed(2).replace(".", ",")} €`;
    }

    function crearCelda(tipo, texto, atributos) {
        const celda = document.createElement(tipo);
        celda.textContent = texto;
        if (atributos) Object.assign(celda, atributos);
        return celda;
    }

    function construirTabla() {
        const tabla = document.createElement("table");
        tabla.id = "tabla-dinamica-costes";
        tabla.hidden = true;
        tabla.appendChild(crearCelda("caption", "Posibles costes de un folleto de publicidad impreso"));

        const thead = tabla.createTHead();
        const fila1 = thead.insertRow();
        fila1.appendChild(crearCelda("th", "Número de páginas", { rowSpan: 2, scope: "col" }));
        fila1.appendChild(crearCelda("th", "Número de fotos", { rowSpan: 2, scope: "col" }));
        fila1.appendChild(crearCelda("th", "Blanco y negro", { colSpan: 2, scope: "colgroup" }));
        fila1.appendChild(crearCelda("th", "Color", { colSpan: 2, scope: "colgroup" }));

        const fila2 = thead.insertRow();
        ["150-300 dpi", "450-900 dpi", "150-300 dpi", "450-900 dpi"].forEach(function (dpi) {
            fila2.appendChild(crearCelda("th", dpi, { scope: "col" }));
        });

        const tbody = tabla.createTBody();
        for (let paginas = 1; paginas <= NUM_FILAS; paginas++) {
            const fotos = paginas * TARIFAS.fotosPorPagina;
            const fila = tbody.insertRow();
            fila.appendChild(crearCelda("td", paginas));
            fila.appendChild(crearCelda("td", fotos));
            [false, true].forEach(function (esColor) {
                [false, true].forEach(function (esAlta) {
                    fila.appendChild(crearCelda("td", formatearEuros(calcularCoste(paginas, fotos, esColor, esAlta))));
                });
            });
        }
        return tabla;
    }

    const tabla = construirTabla();
    contenedor.appendChild(tabla);

    boton.setAttribute("aria-controls", tabla.id);
    boton.setAttribute("aria-expanded", "false");
    boton.addEventListener("click", function () {
        tabla.hidden = !tabla.hidden;
        boton.textContent = tabla.hidden ? "Ver posibles costes" : "Ocultar posibles costes";
        boton.setAttribute("aria-expanded", String(!tabla.hidden));
    });
});
