<?php
require_once 'inc/funciones.php';
usuario_opcional();
$title = 'Declaración de accesibilidad';
$css = array('accesibilidad');
$js = array();
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
<main id="contenido">
        <h1>Declaración de accesibilidad</h1>
        <p>Pisos &amp; Inmuebles quiere que su sitio web pueda ser utilizado por el mayor número posible de personas, con independencia de sus capacidades y de las características técnicas del equipo con el que accedan. Esta declaración describe qué medidas de accesibilidad se han aplicado, cómo activarlas y qué limitaciones conocidas existen.</p>
        <p>Fecha de la declaración: 22 de octubre de 2026. Se ha realizado mediante una autoevaluación del equipo de desarrollo, no mediante una auditoría externa.</p>

        <nav aria-labelledby="indice-titulo">
            <h2 id="indice-titulo">Contenido de esta declaración</h2>
            <ol>
                <li><a href="#estado">Estado de cumplimiento</a></li>
                <li><a href="#semantica">Etiquetado semántico de las páginas</a></li>
                <li><a href="#imagenes">Texto alternativo de las imágenes</a></li>
                <li><a href="#colores">Uso correcto de los colores</a></li>
                <li><a href="#estilos">Estilos alternativos y cómo activarlos</a></li>
                <li><a href="#teclado">Navegación con teclado y lectores de pantalla</a></li>
                <li><a href="#formularios">Formularios</a></li>
                <li><a href="#impresion">Versión impresa</a></li>
                <li><a href="#limitaciones">Contenido no accesible y limitaciones</a></li>
                <li><a href="#contacto">Observaciones y datos de contacto</a></li>
            </ol>
        </nav>

        <section aria-labelledby="estado">
            <h2 id="estado">1. Estado de cumplimiento</h2>
            <p>Como objetivo de diseño se han seguido las Pautas de Accesibilidad para el Contenido Web (WCAG) 2.1 del W3C. El sitio cumple <strong>parcialmente</strong> el nivel AA: las medidas descritas a continuación están implementadas, pero se mantienen las limitaciones indicadas en el apartado 9.</p>
            <p>La obligación de publicar una declaración de accesibilidad procede de la Directiva (UE) 2016/2102, para el sector público, y de la Directiva (UE) 2019/882, que la amplía progresivamente al sector privado.</p>
        </section>

        <section aria-labelledby="semantica">
            <h2 id="semantica">2. Etiquetado semántico de las páginas</h2>
            <ul>
                <li>Todas las páginas declaran el idioma (<code>lang="es"</code>) y la codificación UTF-8, y tienen un título (<code>title</code>) distinto que describe su contenido.</li>
                <li>La estructura usa las etiquetas HTML5 que corresponden a cada función: <code>header</code>, <code>nav</code>, <code>main</code>, <code>section</code>, <code>article</code>, <code>figure</code> y <code>footer</code>, en lugar de <code>div</code> genéricos.</li>
                <li>Cada página tiene un único encabezado de primer nivel (<code>h1</code>) y los demás encabezados se anidan en orden jerárquico.</li>
                <li>Las zonas de navegación se identifican con <code>aria-label</code> ("Navegación principal", "Menú de usuario registrado") para que los lectores de pantalla puedan distinguirlas.</li>
                <li>Los datos tabulares (tarifas) usan <code>table</code>, <code>caption</code> y celdas de cabecera <code>th scope="col"</code>; las características de un anuncio usan una lista de definición (<code>dl</code>, <code>dt</code>, <code>dd</code>).</li>
                <li>El orden del código fuente coincide con el orden de lectura visual, de modo que la página tiene sentido al leerse de forma lineal o sin hojas de estilo.</li>
            </ul>
        </section>

        <section aria-labelledby="imagenes">
            <h2 id="imagenes">3. Texto alternativo de las imágenes</h2>
            <ul>
                <li>Las imágenes que transmiten información (fotografías de los anuncios, fotos de perfil, logotipo) tienen un atributo <code>alt</code> descriptivo, por ejemplo "Foto del salón del piso" o "Foto de perfil de Usuario1".</li>
                <li>Los iconos de Font Awesome son meramente decorativos, ya que siempre van acompañados de texto; se ocultan a las tecnologías de apoyo con <code>aria-hidden="true"</code>.</li>
                <li>Las valoraciones con estrellas incluyen un texto equivalente sólo para lectores de pantalla ("4 de 5 estrellas") y las estrellas gráficas se ocultan para ellos.</li>
                <li>La muestra del color elegido para el folleto tiene una etiqueta accesible (<code>aria-label</code>).</li>
            </ul>
        </section>

        <section aria-labelledby="colores">
            <h2 id="colores">4. Uso correcto de los colores</h2>
            <ul>
                <li>Ninguna información importante se transmite sólo mediante el color: los enlaces del estilo de alto contraste van siempre subrayados, y las valoraciones se acompañan de texto y número.</li>
                <li>Las combinaciones de colores se han comprobado con herramientas de contraste (WebAIM Contrast Checker). Las relaciones de contraste mínimas entre el texto y su fondo son las de la tabla siguiente.</li>
                <li>Todos los colores se definen mediante variables CSS, de modo que cada estilo alternativo sólo redefine la paleta sin modificar el HTML.</li>
                <li>Se ha evitado fiar la diferenciación de elementos a pares de colores problemáticos para el daltonismo (rojo/verde): los botones se distinguen también por su texto, su forma y su estado de foco.</li>
            </ul>
            <div class="tabla">
                <table>
                    <caption>Contraste mínimo del texto según el estilo seleccionado</caption>
                    <thead>
                        <tr>
                            <th scope="col">Estilo</th>
                            <th scope="col">Texto principal sobre sus fondos</th>
                            <th scope="col">Criterio WCAG</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Estilo principal</th>
                            <td>Al menos 6:1 (17:1 sobre el fondo de página)</td>
                            <td>1.4.3 Contraste mínimo (AA)</td>
                        </tr>
                        <tr>
                            <th scope="row">Modo noche</th>
                            <td>Al menos 4,8:1 (14:1 sobre el fondo de página)</td>
                            <td>1.4.3 Contraste mínimo (AA)</td>
                        </tr>
                        <tr>
                            <th scope="row">Alto contraste</th>
                            <td>Al menos 12:1 (21:1 sobre el fondo de página); enlaces al menos 7:1</td>
                            <td>1.4.6 Contraste mejorado (AAA)</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="estilos">
            <h2 id="estilos">5. Estilos alternativos y cómo activarlos</h2>
            <p>Además del estilo principal, el sitio ofrece cinco estilos adicionales que se seleccionan <strong>desde el propio navegador</strong>, sin necesidad de modificar ninguna página:</p>
            <div class="tabla">
                <table>
                    <caption>Estilos disponibles</caption>
                    <thead>
                        <tr>
                            <th scope="col">Nombre en el menú del navegador</th>
                            <th scope="col">Para quién es útil</th>
                            <th scope="col">Qué cambia</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">Estilo principal</th>
                            <td>Uso general.</td>
                            <td>Es el que se muestra por defecto.</td>
                        </tr>
                        <tr>
                            <th scope="row">Modo noche</th>
                            <td>Personas que usan la web con poca luz o que sufren fatiga visual.</td>
                            <td>Fondos oscuros y texto en blanco desaturado, de bajo brillo.</td>
                        </tr>
                        <tr>
                            <th scope="row">Alto contraste</th>
                            <td>Personas con baja visión que necesitan más contraste.</td>
                            <td>Fondos muy claros, texto negro, bordes gruesos, enlaces subrayados y foco muy visible.</td>
                        </tr>
                        <tr>
                            <th scope="row">Letra grande</th>
                            <td>Personas con baja visión que necesitan un tipo de letra mayor.</td>
                            <td>Texto un 50&nbsp;% mayor, tipografía Atkinson Hyperlegible, más interlineado, líneas de como máximo 80 caracteres y maquetación adaptada.</td>
                        </tr>
                        <tr>
                            <th scope="row">Alto contraste y letra grande</th>
                            <td>Personas con baja visión que necesitan ambas cosas.</td>
                            <td>Combina los dos estilos anteriores.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <h3>Cómo activar un estilo</h3>
            <ol>
                <li><strong>Mozilla Firefox:</strong> pulsa la tecla <kbd>Alt</kbd> para mostrar la barra de menús y elige <em>Ver</em>, <em>Estilo de página</em> y, por último, el estilo deseado.</li>
                <li><strong>Otros navegadores:</strong> algunos navegadores, como Google Chrome, no incluyen esta opción. En ese caso se aplica el estilo principal; puedes usar Firefox o una extensión de tu navegador que permita elegir hojas de estilo alternativas.</li>
            </ol>
            <p>Debes tener en cuenta que el navegador no conserva el estilo elegido al cambiar de página, por lo que hay que volver a seleccionarlo.</p>
            <h3>Otras opciones</h3>
            <ul>
                <li>El diseño es adaptable: también puedes ampliar la página con el zoom del navegador (<kbd>Ctrl</kbd> + <kbd>+</kbd>) y los contenidos se reorganizan sin pérdida de información.</li>
                <li>Si desactivas las hojas de estilo (en Firefox, <em>Ver</em>, <em>Estilo de página</em>, <em>Sin estilo</em>), el contenido sigue siendo comprensible y utilizable.</li>
            </ul>
        </section>

        <section aria-labelledby="teclado">
            <h2 id="teclado">6. Navegación con teclado y lectores de pantalla</h2>
            <ul>
                <li>Todas las páginas empiezan con un enlace "Saltar al contenido principal", oculto visualmente hasta que recibe el foco con la tecla <kbd>Tab</kbd>.</li>
                <li>Todos los enlaces, botones y campos de formulario se pueden usar con el teclado.</li>
                <li>Los elementos interactivos muestran un contorno de foco claramente visible (más grueso en el estilo de alto contraste) y cambian de aspecto al situar el ratón encima.</li>
                <li>Los textos de los enlaces describen su destino; no se usan expresiones como "pincha aquí".</li>
                <li>El sitio no emplea JavaScript, ni contenido que parpadee, ni elementos que se muevan o caduquen.</li>
            </ul>
        </section>

        <section aria-labelledby="formularios">
            <h2 id="formularios">7. Formularios</h2>
            <ul>
                <li>Cada campo tiene una etiqueta <code>label</code> asociada con su <code>id</code>.</li>
                <li>Los campos relacionados se agrupan con <code>fieldset</code> y <code>legend</code>.</li>
                <li>Los campos obligatorios se indican con un asterisco (*) y con el atributo <code>required</code>, y se explica su significado antes del formulario.</li>
                <li>Se emplean los tipos de campo adecuados (<code>email</code>, <code>tel</code>, <code>number</code>, <code>date</code>) para que el navegador ofrezca el teclado o la validación correspondiente.</li>
                <li>Los campos y botones tienen un tamaño suficiente para pulsarlos con facilidad.</li>
            </ul>
        </section>

        <section aria-labelledby="impresion">
            <h2 id="impresion">8. Versión impresa</h2>
            <p>El sitio incluye una hoja de estilo específica para impresión que se aplica automáticamente al imprimir, sin necesidad de una versión especial de las páginas. Imprime en negro sobre blanco, con letra de 12 puntos, oculta la navegación, los botones y las imágenes decorativas, muestra la dirección de los enlaces y añade la dirección de la página y el aviso de derechos de uso. La solicitud de folleto publicitario puede imprimirse como justificante.</p>
        </section>

        <section aria-labelledby="limitaciones">
            <h2 id="limitaciones">9. Contenido no accesible y limitaciones</h2>
            <ul>
                <li>La selección de estilo alternativo depende del navegador y no se mantiene al cambiar de página (se resolverá en futuras versiones del sitio).</li>
                <li>Las fotografías de los anuncios de esta versión del sitio son imágenes de ejemplo y su texto alternativo es genérico.</li>
                <li>Los iconos y la tipografía se cargan desde servicios externos (Font Awesome y Google Fonts); si no están disponibles, el sitio sigue siendo utilizable con las tipografías del sistema.</li>
                <li>No se ha realizado todavía una evaluación con usuarios con discapacidad ni una auditoría externa.</li>
            </ul>
        </section>

        <section aria-labelledby="contacto">
            <h2 id="contacto">10. Observaciones y datos de contacto</h2>
            <p>Si encuentras una barrera de accesibilidad, no puedes acceder a algún contenido o tienes sugerencias para mejorar el sitio, escríbenos:</p>
            <ul>
                <li>Correo electrónico: <a href="mailto:email@dominio.com">email@dominio.com</a></li>
                <li>Teléfono: +34 123456789</li>
            </ul>
            <p>Responsables del sitio: Rodrigo Rosique Gutiérrez y Hugo Carcedo Sánchez.</p>
        </section>
    </main>
<?php require_once 'inc/pie.php'; ?>
