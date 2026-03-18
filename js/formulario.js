// js/formulario.js
 
const API_BASE = 'api/productos.php';
 
function $(id) { return document.getElementById(id); }
 
function showToast(msg, type = 'success') {
  const t = $('toast');
  t.textContent = msg;
  t.className = `show ${type}`;
  setTimeout(() => { t.className = ''; }, 3500);
}
 
// ---- Carga dinámica: Bodegas ----
 
async function cargarBodegas() {
  try {
    const res = await fetch(`${API_BASE}?action=getBodegas`);
    const json = await res.json();
    const sel = $('bodega');
    sel.innerHTML = '<option value="">-- Seleccione --</option>';
    json.data.forEach(b => {
      const opt = document.createElement('option');
      opt.value = b.id;
      opt.textContent = b.nombre;
      sel.appendChild(opt);
    });
  } catch (e) {
    console.error('Error al cargar bodegas:', e);
  }
}
 
// ---- Carga dinámica: Sucursales ----
 
async function cargarSucursales(bodegaId) {
  const sel = $('sucursal');
  sel.innerHTML = '<option value="">-- Seleccione --</option>';
  sel.disabled = true;
  if (!bodegaId) return;
  try {
    const res = await fetch(`${API_BASE}?action=getSucursales&bodega_id=${bodegaId}`);
    const json = await res.json();
    json.data.forEach(s => {
      const opt = document.createElement('option');
      opt.value = s.id;
      opt.textContent = s.nombre;
      sel.appendChild(opt);
    });
    sel.disabled = false;
  } catch (e) {
    console.error('Error al cargar sucursales:', e);
  }
}
 
// ---- Carga dinámica: Monedas ----
 
async function cargarMonedas() {
  try {
    const res = await fetch(`${API_BASE}?action=getMonedas`);
    const json = await res.json();
    const sel = $('moneda');
    sel.innerHTML = '<option value="">-- Seleccione --</option>';
    json.data.forEach(m => {
      const opt = document.createElement('option');
      opt.value = m.id;
      opt.textContent = m.nombre;
      sel.appendChild(opt);
    });
  } catch (e) {
    console.error('Error al cargar monedas:', e);
  }
}
 
// ---- Carga dinámica: Materiales ----
 
async function cargarMateriales() {
  try {
    const res = await fetch(`${API_BASE}?action=getMateriales`);
    const json = await res.json();
    const cont = $('materiales-container');
    cont.innerHTML = '';
    json.data.forEach(m => {
      const label = document.createElement('label');
      label.className = 'checkbox-item';
      label.innerHTML = `<input type="checkbox" name="materiales" value="${m.id}"> ${m.nombre}`;
      cont.appendChild(label);
    });
  } catch (e) {
    console.error('Error al cargar materiales:', e);
  }
}
 
// ---- Verificación código único ----
 
let codigoDebounce = null;
 
async function verificarCodigo(codigo) {
  const statusEl = $('codigo-status');
  statusEl.textContent = '';
  statusEl.className = 'codigo-status';
  if (!codigo) return;
  const regex = /^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]{5,15}$/;
  if (!regex.test(codigo)) return;
  statusEl.textContent = 'Verificando…';
  try {
    const res = await fetch(`${API_BASE}?action=verificarCodigo&codigo=${encodeURIComponent(codigo)}`);
    const json = await res.json();
    if (json.disponible) {
      statusEl.textContent = '✓ Código disponible';
      statusEl.className = 'codigo-status ok';
    } else {
      statusEl.textContent = '✗ Código ya registrado';
      statusEl.className = 'codigo-status taken';
    }
  } catch (e) {
    statusEl.textContent = '';
  }
}
 
// ---- Validaciones ----
 
function validarFormulario() {
 
  const codigo = $('codigo').value.trim();
  if (codigo === '') {
    alert('El código del producto no puede estar en blanco.');
    return false;
  }
  if (!/^(?=.*[A-Za-z])(?=.*[0-9])[A-Za-z0-9]+$/.test(codigo)) {
    alert('El código del producto debe contener letras y números');
    return false;
  }
  if (codigo.length < 5 || codigo.length > 15) {
    alert('El código del producto debe tener entre 5 y 15 caracteres.');
    return false;
  }
  if ($('codigo-status').classList.contains('taken')) {
    alert('El código del producto ya está registrado.');
    return false;
  }
 
  const nombre = $('nombre').value.trim();
  if (nombre === '') {
    alert('El nombre del producto no puede estar en blanco.');
    return false;
  }
  if (nombre.length < 2 || nombre.length > 50) {
    alert('El nombre del producto debe tener entre 2 y 50 caracteres.');
    return false;
  }
 
  if (!$('bodega').value) {
    alert('Debe seleccionar una bodega.');
    return false;
  }
 
  if (!$('sucursal').value) {
    alert('Debe seleccionar una sucursal para la bodega seleccionada.');
    return false;
  }
 
  if (!$('moneda').value) {
    alert('Debe seleccionar una moneda para el producto.');
    return false;
  }
 
  const precio = $('precio').value.trim();
  if (precio === '') {
    alert('El precio del producto no puede estar en blanco.');
    return false;
  }
  if (!/^\d+(\.\d{1,2})?$/.test(precio) || parseFloat(precio) <= 0) {
    alert('El precio del producto debe ser un número positivo con hasta dos decimales.');
    return false;
  }
 
  if (document.querySelectorAll('input[name="materiales"]:checked').length < 2) {
    alert('Debe seleccionar al menos dos materiales para el producto.');
    return false;
  }
 
  const descripcion = $('descripcion').value.trim();
  if (descripcion === '') {
    alert('La descripción del producto no puede estar en blanco.');
    return false;
  }
  if (descripcion.length < 10 || descripcion.length > 1000) {
    alert('La descripción del producto debe tener entre 10 y 1000 caracteres.');
    return false;
  }
 
  return true;
}
 
// ---- Envío AJAX ----
 
async function guardarProducto(e) {
  e.preventDefault();
 
  if (!validarFormulario()) return;
 
  const materiales = [...document.querySelectorAll('input[name="materiales"]:checked')]
    .map(cb => cb.value);
 
  const payload = {
    codigo:      $('codigo').value.trim(),
    nombre:      $('nombre').value.trim(),
    bodega_id:   $('bodega').value,
    sucursal_id: $('sucursal').value,
    moneda_id:   $('moneda').value,
    precio:      $('precio').value.trim(),
    materiales:  materiales,
    descripcion: $('descripcion').value.trim(),
  };
 
  const btn = $('btn-guardar');
  btn.disabled = true;
  btn.textContent = 'Guardando…';
 
  try {
    const res = await fetch(`${API_BASE}?action=guardarProducto`, {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload),
    });
    const json = await res.json();
 
    if (json.success) {
      showToast('¡Producto registrado exitosamente!', 'success');
      document.getElementById('form-producto').reset();
      $('sucursal').innerHTML = '<option value="">-- Seleccione --</option>';
      $('sucursal').disabled = true;
      $('codigo-status').textContent = '';
      $('codigo-status').className = 'codigo-status';
    } else {
      showToast(json.message || 'Error al guardar el producto.', 'error');
    }
  } catch (err) {
    showToast('Error de conexión. Intente nuevamente.', 'error');
    console.error(err);
  } finally {
    btn.disabled = false;
    btn.textContent = 'Guardar Producto';
  }
}
 
// ---- Event Listeners ----
 
document.addEventListener('DOMContentLoaded', () => {
  cargarBodegas();
  cargarMonedas();
  cargarMateriales();
 
  $('bodega').addEventListener('change', function () {
    cargarSucursales(this.value);
  });
 
  $('codigo').addEventListener('input', function () {
    clearTimeout(codigoDebounce);
    codigoDebounce = setTimeout(() => verificarCodigo(this.value.trim()), 500);
  });
 
  document.getElementById('form-producto').addEventListener('submit', guardarProducto);
});