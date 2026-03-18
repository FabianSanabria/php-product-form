<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Formulario de Producto</title>
  <link rel="stylesheet" href="styles/formulario.css" />
</head>
<body>

  <div class="form-wrapper">
    <h1>Formulario de Producto</h1>

    <form id="form-producto" novalidate>
      <div class="form-grid">

        <!-- ===== Código ===== -->
        <div class="form-group">
          <label for="codigo">Código</label>
          <input
            type="text"
            id="codigo"
            name="codigo"
            placeholder="Ej: PROD01K"
            maxlength="15"
            autocomplete="off"
          />
          <span id="codigo-status" class="codigo-status"></span>
          <span id="error-codigo" class="field-error"></span>
        </div>

        <!-- ===== Nombre ===== -->
        <div class="form-group">
          <label for="nombre">Nombre</label>
          <input
            type="text"
            id="nombre"
            name="nombre"
            placeholder="Ej: Set Comedor"
            maxlength="50"
          />
          <span id="error-nombre" class="field-error"></span>
        </div>

        <!-- ===== Bodega ===== -->
        <div class="form-group">
          <label for="bodega">Bodega</label>
          <select id="bodega" name="bodega_id">
            <option value="">-- Seleccione --</option>
          </select>
          <span id="error-bodega" class="field-error"></span>
        </div>

        <!-- ===== Sucursal ===== -->
        <div class="form-group">
          <label for="sucursal">Sucursal</label>
          <select id="sucursal" name="sucursal_id" disabled>
            <option value="">-- Seleccione --</option>
          </select>
          <span id="error-sucursal" class="field-error"></span>
        </div>

        <!-- ===== Moneda ===== -->
        <div class="form-group">
          <label for="moneda">Moneda</label>
          <select id="moneda" name="moneda_id">
            <option value="">-- Seleccione --</option>
          </select>
          <span id="error-moneda" class="field-error"></span>
        </div>

        <!-- ===== Precio ===== -->
        <div class="form-group">
          <label for="precio">Precio</label>
          <input
            type="text"
            id="precio"
            name="precio"
            placeholder="Ej: 1500.00"
            autocomplete="off"
          />
          <span id="error-precio" class="field-error"></span>
        </div>

        <!-- ===== Materiales (checkboxes) ===== -->
        <div class="form-group full-width">
          <label>Material del Producto</label>
          <div id="materiales-container" class="checkbox-group">
            <!-- Cargado dinámicamente por JS -->
          </div>
          <span id="error-materiales" class="field-error"></span>
        </div>

        <!-- ===== Descripción ===== -->
        <div class="form-group full-width">
          <label for="descripcion">Descripción</label>
          <textarea
            id="descripcion"
            name="descripcion"
            placeholder="Ingrese una descripción detallada del producto…"
            maxlength="1000"
          ></textarea>
          <span id="error-descripcion" class="field-error"></span>
        </div>

        <!-- ===== Botón ===== -->
        <div class="btn-save-wrapper">
          <button type="submit" id="btn-guardar" class="btn-save">
            Guardar Producto
          </button>
        </div>

      </div><!-- /.form-grid -->
    </form>
  </div><!-- /.form-wrapper -->

  <!-- Toast de notificación -->
  <div id="toast"></div>

  <script src="js/formulario.js"></script>
</body>
</html>
