<?php
require_once 'inc/funciones.php';
require_once 'inc/db.php';

$usuarioActual = usuario_obligatorio();

$anunciosUsuario = [];
$errorBD = null;

try {
    $stmt = $mysqli->prepare(
        "SELECT a.IdAnuncio, a.Titulo, a.Ciudad, a.Precio, a.FRegistro, p.NomPais
         FROM Anuncios a
         INNER JOIN Paises p ON a.Pais = p.IdPais
         INNER JOIN Usuarios u ON a.Usuario = u.IdUsuario
         WHERE u.NomUsuario = ?
         ORDER BY a.FRegistro DESC"
    );
    $stmt->bind_param('s', $usuarioActual);
    $stmt->execute();
    $res = $stmt->get_result();
    while ($fila = $res->fetch_assoc()) {
        $anunciosUsuario[] = $fila;
    }
    $res->close();
    $stmt->close();
} catch (mysqli_sql_exception $e) {
    error_log('Error al cargar anuncios en solicitar_folleto.php: ' . $e->getMessage());
    $errorBD = 'No se han podido cargar tus anuncios en este momento.';
} finally {
    if (isset($mysqli) && $mysqli instanceof mysqli) {
        $mysqli->close();
    }
}

// Tabla de posibles costes: páginas, fotos (3 por página) y los 4 costes (B/N bajo, B/N alto, color bajo, color alto)
$filas = array();
for ($paginas = 1; $paginas <= 15; $paginas++) {
    $fotos = $paginas * FOTOS_POR_PAGINA;
    $filas[] = array($paginas, $fotos,
        coste_folleto($paginas, $fotos, false, false), coste_folleto($paginas, $fotos, false, true),
        coste_folleto($paginas, $fotos, true, false), coste_folleto($paginas, $fotos, true, true));
}
$title = 'Solicitar folleto';
$css = array('solicitar_folleto', 'errores');
$js = array('folleto_tabla');
require_once 'inc/cabecera.php';
require_once 'inc/inicio.php';
?>
    <main id="contenido">
      <div id="tarifas">
        <section>
          <div>
            <h1>Solicitud de impresión de folleto publicitario</h1>
            <p>
              Mediante esta opción puedes solicitar la impresión y envío de uno
              de tus anuncios a todo color, toda resolución. Lorem ipsum dolor
              sit amet consectetur, adipisicing elit. Amet et animi asperiores
              fugit ipsam, aut error aspernatur tempore recusandae in!
            </p>
          </div>

          <h2>Tarifas</h2>
          <table>
            <caption>Tarifas para la impresión.</caption>
            <thead>
              <tr>
                <th scope="col">Concepto</th>
                <th scope="col">Tarifa</th>
              </tr>
            </thead>
            <tbody>
              <tr><td>Coste procesamiento y envío</td><td>10 €</td></tr>
              <tr><td>&lt; 5 páginas</td><td>2 € por pág.</td></tr>
              <tr><td>entre 5 - 10 páginas</td><td>1.8 € por pág.</td></tr>
              <tr><td>&gt; 10 páginas</td><td>1.6 € por pág.</td></tr>
              <tr><td>Blanco y negro</td><td>0 €</td></tr>
              <tr><td>Color</td><td>0.5 € por foto</td></tr>
              <tr><td>Resolución &le; 300 dpi</td><td>0 € por foto</td></tr>
              <tr><td>Resolución &gt; 300 dpi</td><td>0.2 € por foto</td></tr>
            </tbody>
          </table>
        </section>
      </div>

      <!-- Tabla de costes calculada con PHP -->
      <section id="seccion-costes-php">
        <h2>Costes de un folleto (calculados con PHP)</h2>
        <table id="tabla-costes-php">
          <caption>Posibles costes de un folleto de publicidad impreso</caption>
          <thead>
            <tr>
              <th scope="col" rowspan="2">Número de páginas</th>
              <th scope="col" rowspan="2">Número de fotos</th>
              <th scope="colgroup" colspan="2">Blanco y negro</th>
              <th scope="colgroup" colspan="2">Color</th>
            </tr>
            <tr>
              <th scope="col">150-300 dpi</th>
              <th scope="col">450-900 dpi</th>
              <th scope="col">150-300 dpi</th>
              <th scope="col">450-900 dpi</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($filas as $fila): ?>
            <tr>
              <td><?= e($fila[0]) ?></td>
              <td><?= e($fila[1]) ?></td>
              <td><?= e(euros($fila[2])) ?></td>
              <td><?= e(euros($fila[3])) ?></td>
              <td><?= e(euros($fila[4])) ?></td>
              <td><?= e(euros($fila[5])) ?></td>
            </tr>
<?php endforeach; ?>
          </tbody>
        </table>
      </section>

      <!-- La misma tabla calculada con JavaScript (js/folleto_tabla.js), para comprobar que coinciden -->
      <section id="seccion-calculo-costes">
        <button type="button" id="btn-toggle-tabla">Ver posibles costes</button>
        <div id="contenedor-tabla-costes"></div>
      </section>

      <section id="tus-anuncios">
        <h2>Tus anuncios disponibles</h2>
<?php if ($errorBD !== null): ?>
        <p class="mensaje-error" role="alert"><?= e($errorBD) ?></p>
<?php elseif (empty($anunciosUsuario)): ?>
        <p>No tienes anuncios registrados todavía.</p>
<?php else: ?>
        <ul>
<?php foreach ($anunciosUsuario as $an): ?>
          <li><?= e($an['Titulo']) ?> — <?= e($an['Ciudad']) ?>, <?= e($an['NomPais']) ?> (<?= e((string) $an['Precio']) ?> €)</li>
<?php endforeach; ?>
        </ul>
<?php endif; ?>
      </section>

      <section id="formulario">
        <h2>Formulario de solicitud</h2>
        <p>
          Rellena el siguiente formulario aportando todos los detalles para confeccionar tu folleto publicitario.
          <br />
          Los campos marcados con un asterisco (*) son obligatorios.
        </p>

        <form action="respuesta_folleto.php" method="post" id="form-folleto" novalidate>
          <fieldset>
            <legend>Información adicional</legend>
            <label for="descripcion">Texto adicional</label>
            <textarea id="descripcion" name="descripcion" placeholder="Información adicional a lo que ya tiene el propio anuncio..."></textarea>
          </fieldset>

          <fieldset>
            <legend>Datos Personales y de Envío</legend>

            <label for="nombre">Nombre completo (*)</label>
            <input type="text" id="nombre" name="nombre" maxlength="200" placeholder="Ingresar nombre..." />

            <label for="email">Correo electrónico (*)</label>
            <input type="text" id="email" name="email" placeholder="Ingresar email..." aria-describedby="ayuda-email" />
            <small id="ayuda-email" class="ayuda">Ejemplo: nombre.apellido@dominio.com</small>

            <label for="calle">Calle (*)</label>
            <input type="text" id="calle" name="calle" placeholder="Ingresar calle..." />

            <label for="numcalle">Número (*)</label>
            <input type="text" inputmode="numeric" id="numcalle" name="numcalle" placeholder="Ingresar número de la calle..." />

            <label for="piso">Piso (*)</label>
            <input type="text" id="piso" name="piso" placeholder="Ingresar piso..." />

            <label for="puerta">Puerta (*)</label>
            <input type="text" id="puerta" name="puerta" placeholder="Ingresar puerta..." />

            <label for="codpostal">Código postal (*)</label>
            <input type="text" inputmode="numeric" maxlength="5" id="codpostal" name="codpostal" placeholder="03110" aria-describedby="ayuda-cp" />
            <small id="ayuda-cp" class="ayuda">5 dígitos. Ejemplo: 03110</small>

            <label for="telefono">Teléfono</label>
            <input type="tel" name="telefono" id="telefono" maxlength="20" placeholder="Número de teléfono..." />

            <label for="pais">País (*)</label>
            <select name="pais" id="pais">
              <option value="españa">España</option>
            </select>

            <label for="localidad">Localidad (*)</label>
            <select name="localidad" id="localidad">
              <option value="alicante">Alicante</option>
            </select>

            <label for="provincia">Provincia (*)</label>
            <select name="provincia" id="provincia">
              <option value="alicante">Alicante</option>
            </select>
          </fieldset>

          <fieldset>
            <legend>Configuración del Folleto</legend>

            <label for="color_portada">Color base de la portada (*):</label>
            <input type="color" id="color_portada" name="color_portada" value="#000000" />

            <label for="num_copias">Número de copias (*):</label>
            <input type="text" inputmode="numeric" id="num_copias" name="num_copias" value="1" />

            <label for="resolucion">Resolución de fotografías (DPI) (*):</label>
            <div class="rango">
              <span aria-hidden="true">150 DPI</span>
              <input type="range" id="resolucion" name="resolucion" min="150" max="900" step="150" value="150" />
              <span aria-hidden="true">900 DPI</span>
            </div>

            <label for="anuncio">Anuncio (*)</label>
            <select name="anuncio" id="anuncio">
<?php if (empty($anunciosUsuario)): ?>
              <option value="">No tienes anuncios disponibles</option>
<?php else: ?>
    <?php foreach ($anunciosUsuario as $an): ?>
              <option value="<?= e((string) $an['IdAnuncio']) ?>"><?= e($an['Titulo']) ?></option>
    <?php endforeach; ?>
<?php endif; ?>
            </select>

            <label for="recepcion">Fecha de recepción</label>
            <input type="text" name="recepcion" id="recepcion" placeholder="dd/mm/aaaa" inputmode="numeric" maxlength="10" aria-describedby="ayuda-recepcion" />
            <small id="ayuda-recepcion" class="ayuda">Opcional. Formato dd/mm/aaaa. Ejemplo: 15/12/2026</small>

            <fieldset class="radio-group" id="fieldset-color">
              <legend>¿Impresión a color? (*)</legend>
              <div class="radio-container">
                <input type="radio" name="color" id="color_1" value="1" />
                <label for="color_1">Color</label>
              </div>
              <div class="radio-container">
                <input type="radio" name="color" id="color_2" value="2" />
                <label for="color_2">Blanco y negro</label>
              </div>
            </fieldset>

            <fieldset class="radio-group" id="fieldset-precio">
              <legend>¿Impresión del precio? (*)</legend>
              <div class="radio-container">
                <input type="radio" name="precio" id="si" value="1" />
                <label for="si">Sí</label>
              </div>
              <div class="radio-container">
                <input type="radio" name="precio" id="no" value="2" />
                <label for="no">No</label>
              </div>
            </fieldset>
          </fieldset>

          <div class="button-group">
            <button type="submit">Solicitar</button>
            <button type="reset">Limpiar formulario</button>
          </div>
        </form>
      </section>
    </main>
<?php require_once 'inc/pie.php'; ?>