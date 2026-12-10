<?php
/* Componente reutilizable para pintar el <select> dinámico de Países desde la BD. */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/funciones.php';

/**
 * Devuelve todos los países ordenados alfabéticamente desde la tabla Paises.
 *
 * @return array<int, array{IdPais: int, NomPais: string}>
 */
function obtener_paises()
{
    global $mysqli;

    $paises = array();
    $sql = "SELECT IdPais, NomPais FROM Paises ORDER BY NomPais ASC";
    $resultado = $mysqli->query($sql);

    while ($fila = $resultado->fetch_assoc()) {
        $paises[] = array(
            'IdPais'  => (int) $fila['IdPais'],
            'NomPais' => $fila['NomPais'],
        );
    }
    $resultado->free();

    return $paises;
}

/**
 * Imprime el elemento <select> de países con opción seleccionada opcional.
 *
 * @param int|string|null $paisSeleccionado IdPais que debe aparecer seleccionado.
 * @param string          $name             Atributo name del <select> (por defecto 'pais').
 * @param string          $id               Atributo id del <select> (por defecto 'pais').
 * @param string          $placeholder      Texto de la primera opción vacía.
 */
function render_select_paises($paisSeleccionado = null, $name = 'pais', $id = 'pais', $placeholder = 'Selecciona un país...')
{
    $paises = array();
    $errorCarga = false;

    try {
        $paises = obtener_paises();
    } catch (mysqli_sql_exception $e) {
        error_log('Error cargando países desde BD: ' . $e->getMessage());
        $errorCarga = true;
    }

    $seleccionado = ($paisSeleccionado !== null && $paisSeleccionado !== '') ? (int) $paisSeleccionado : null;
    ?>
    <select id="<?= e($id) ?>" name="<?= e($name) ?>">
      <option value=""><?= e($placeholder) ?></option>
<?php foreach ($paises as $pais): ?>
      <option value="<?= e($pais['IdPais']) ?>"<?= ($seleccionado === $pais['IdPais']) ? ' selected' : '' ?>>
        <?= e($pais['NomPais']) ?>
      </option>
<?php endforeach; ?>
    </select>
<?php if ($errorCarga): ?>
    <p class="mensaje-error" role="alert">No se pudieron cargar los países.</p>
<?php endif;
}