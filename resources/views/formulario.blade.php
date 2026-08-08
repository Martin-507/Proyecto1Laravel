<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Gestión de clientes, cobradores, zonas, fotos y archivos del proyecto." />
  <meta name="theme-color" content="#1f2937" />
  <title>Gestión de Clientes</title>
  <link rel="icon" href="{{ asset('favicon.png') }}" type="image/png" />
  <link rel="stylesheet" href="{{ asset('cara.css') }}" />
</head>
<body>
  <div class="container">
    <header class="app-header">
      <div class="app-brand">
        <img src="{{ asset('favicon.png') }}" alt="Logo de Clientes &amp; Cobranzas" class="app-logo">
        <div>
          <h1>Clientes &amp; Cobranzas</h1>
          <p class="app-slogan">Administra clientes, cobradores, zonas y archivos</p>
        </div>
      </div>
      <div id="reloj">
        <span id="relojFecha"></span>
        <span id="relojHora"></span>
      </div>
    </header>
    <p id="resultado"></p>
  </div>

  <div class="container">
    <div class="tabs">
      <button class="tab" data-tab="cliente">Clientes</button>
      <button class="tab" data-tab="cobrador">Cobradores</button>
      <button class="tab" data-tab="zona">Zonas</button>
      <button class="tab" data-tab="historial">Historial</button>
    </div>

    <div class="tab-panel" id="panelCliente" style="display:none">
      <form id="formCliente">
        <label>Nombre <input type="text" name="nombre" placeholder="Nombre" required></label>
        <label>Documento <input type="text" name="documento" placeholder="Documento"></label>
        <span class="consultar-dni-fila">
          <label>DNI <input type="text" class="dni-consulta" placeholder="DNI para consultar" inputmode="numeric" pattern="[0-9]{8}" title="DNI de 8 dígitos"></label>
          <button type="button" class="btn-consultar-dni" data-campo-nombre="nombre" data-tabla="cliente">🔍 Consultar DNI</button>
        </span>
        <label>Celular <input type="number" name="celular" placeholder="Celular" required></label>
        <label>Dirección <input type="text" name="direccion" placeholder="Dirección" required></label>
        <label>Foto <input type="file" name="foto" accept="image/*" hidden
          onchange="fotoNombre(this)"></label>
        <button type="button" data-subir-foto>Subir foto</button>
        <button type="button" class="btn-eliminar-foto" data-eliminar-foto="cliente" hidden>🗑 Eliminar foto</button>
        <span class="foto-nombre" hidden></span>
        <select name="estado" hidden>
          <option value="1">Activo</option>
          <option value="0">Suspendido</option>
        </select>
        <input type="hidden" name="id_cliente">
        <button type="submit">Guardar</button>
        <button type="button" class="btn-limpiar" data-limpiar="cliente">Limpiar campos</button>
        <button type="button" class="btn-ficha-pdf" data-tabla="cliente">📄 Ficha PDF</button>
        <label class="chk-label">
          <input type="checkbox" class="chk-inactivos" data-tabla="cliente"> Mostrar inactivos
        </label>
      </form>
      <button type="button" class="btn-toggle-buscar" data-toggle-buscar="cliente">🔍 Buscar</button>
      <button type="button" class="btn-exportar-pdf" data-tabla="cliente">⬇ Exportar PDF</button>
      <button type="button" class="btn-exportar-csv" data-tabla="cliente">⬇ Datos CSV</button>
      <button type="button" class="btn-exportar-excel" data-tabla="cliente">⬇ Datos Excel</button>
      <form class="buscar-form" data-buscar-form="cliente" onsubmit="return false" style="display:none">
        <div class="buscar-fila">
          <span class="buscar-label">ID</span><input type="search" data-bcampo="id_cliente" inputmode="numeric" pattern="[0-9]*">
          <span class="buscar-label">Nombre</span><input type="search" data-bcampo="nombre">
          <span class="buscar-label">Documento</span><input type="search" data-bcampo="documento">
          <span class="buscar-label">Celular</span><input type="search" data-bcampo="celular">
          <span class="buscar-label">Dirección</span><input type="search" data-bcampo="dirección">
          <span class="buscar-label">Estado</span>
          <select data-bcampo="estado">
            <option value="">Todos</option>
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
          </select>
          <span class="buscar-label">Creado</span><input type="search" data-bcampo="creado_en">
          <span class="buscar-label">Foto</span><input type="search" data-bcampo="foto">
          <span class="buscar-label">Archivo</span><input type="search" data-bcampo="archivo">
        </div>
        <div class="busqueda-acciones">
          <button type="button" class="btn-buscar" data-buscar="cliente">Buscar</button>
          <button type="button" class="btn-limpiar-buscar" data-limpiar-buscar="cliente">Limpiar</button>
        </div>
      </form>
      <table id="tablaCliente" style="display:none">
        <thead>
          <tr>
            <th>ID</th><th>Nombres</th><th>Documento</th>
            <th>Celular</th><th>Dirección</th><th>Estado</th><th>Creado</th><th>Foto</th><th>Archivos</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      <div class="paginacion" data-tabla="cliente"></div>
    </div>

    <div class="tab-panel" id="panelCobrador" style="display:none">
      <form id="formCobrador">
        <label>Nombre <input type="text" name="nombre" placeholder="Nombre del cobrador" required></label>
        <span class="consultar-dni-fila">
          <label>DNI <input type="text" class="dni-consulta" placeholder="DNI para consultar" inputmode="numeric" pattern="[0-9]{8}" title="DNI de 8 dígitos"></label>
          <button type="button" class="btn-consultar-dni" data-campo-nombre="nombre" data-tabla="cobrador">🔍 Consultar DNI</button>
        </span>
        <label>Foto <input type="file" name="foto" accept="image/*" hidden
          onchange="fotoNombre(this)"></label>
        <button type="button" data-subir-foto>Subir foto</button>
        <button type="button" class="btn-eliminar-foto" data-eliminar-foto="cobrador" hidden>🗑 Eliminar foto</button>
        <span class="foto-nombre" hidden></span>
        <select name="estado" hidden>
          <option value="1">Activo</option>
          <option value="0">Suspendido</option>
        </select>
        <input type="hidden" name="id_cobrador">
        <button type="submit">Guardar</button>
        <button type="button" class="btn-limpiar" data-limpiar="cobrador">Limpiar campos</button>
        <button type="button" class="btn-ficha-pdf" data-tabla="cobrador">📄 Ficha PDF</button>
        <label class="chk-label">
          <input type="checkbox" class="chk-inactivos" data-tabla="cobrador"> Mostrar inactivos
        </label>
      </form>
      <button type="button" class="btn-toggle-buscar" data-toggle-buscar="cobrador">🔍 Buscar</button>
      <button type="button" class="btn-exportar-pdf" data-tabla="cobrador">⬇ Exportar PDF</button>
      <button type="button" class="btn-exportar-csv" data-tabla="cobrador">⬇ Datos CSV</button>
      <button type="button" class="btn-exportar-excel" data-tabla="cobrador">⬇ Datos Excel</button>
      <form class="buscar-form" data-buscar-form="cobrador" onsubmit="return false" style="display:none">
        <div class="buscar-fila">
          <span class="buscar-label">ID</span><input type="search" data-bcampo="id_cobrador" inputmode="numeric" pattern="[0-9]*">
          <span class="buscar-label">Nombre</span><input type="search" data-bcampo="nombre">
          <span class="buscar-label">Estado</span>
          <select data-bcampo="estado">
            <option value="">Todos</option>
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
          </select>
          <span class="buscar-label">Creado</span><input type="search" data-bcampo="creado_en">
          <span class="buscar-label">Foto</span><input type="search" data-bcampo="foto">
          <span class="buscar-label">Archivo</span><input type="search" data-bcampo="archivo">
        </div>
        <div class="busqueda-acciones">
          <button type="button" class="btn-buscar" data-buscar="cobrador">Buscar</button>
          <button type="button" class="btn-limpiar-buscar" data-limpiar-buscar="cobrador">Limpiar</button>
        </div>
      </form>
      <table id="tablaCobrador" style="display:none">
        <thead>
          <tr><th>ID</th><th>Nombre</th><th>Estado</th><th>Creado</th><th>Foto</th><th>Archivos</th></tr>
        </thead>
        <tbody></tbody>
      </table>
      <div class="paginacion" data-tabla="cobrador"></div>
    </div>

    <div class="tab-panel" id="panelZona" style="display:none">
      <form id="formZona">
        <label>Descripción <input type="text" name="descripcion" placeholder="Descripción de la zona" required></label>
        <label>Foto <input type="file" name="foto" accept="image/*" hidden
          onchange="fotoNombre(this)"></label>
        <button type="button" data-subir-foto>Subir foto</button>
        <button type="button" class="btn-eliminar-foto" data-eliminar-foto="zona" hidden>🗑 Eliminar foto</button>
        <span class="foto-nombre" hidden></span>
        <select name="estado" hidden>
          <option value="1">Activo</option>
          <option value="0">Suspendido</option>
        </select>
        <input type="hidden" name="id_zona">
        <button type="submit">Guardar</button>
        <button type="button" class="btn-limpiar" data-limpiar="zona">Limpiar campos</button>
        <button type="button" class="btn-ficha-pdf" data-tabla="zona">📄 Ficha PDF</button>
        <label class="chk-label">
          <input type="checkbox" class="chk-inactivos" data-tabla="zona"> Mostrar inactivos
        </label>
      </form>
      <button type="button" class="btn-toggle-buscar" data-toggle-buscar="zona">🔍 Buscar</button>
      <button type="button" class="btn-exportar-pdf" data-tabla="zona">⬇ Exportar PDF</button>
      <button type="button" class="btn-exportar-csv" data-tabla="zona">⬇ Datos CSV</button>
      <button type="button" class="btn-exportar-excel" data-tabla="zona">⬇ Datos Excel</button>
      <form class="buscar-form" data-buscar-form="zona" onsubmit="return false" style="display:none">
        <div class="buscar-fila">
          <span class="buscar-label">ID</span><input type="search" data-bcampo="id_zona" inputmode="numeric" pattern="[0-9]*">
          <span class="buscar-label">Descripción</span><input type="search" data-bcampo="descripcion">
          <span class="buscar-label">Estado</span>
          <select data-bcampo="estado">
            <option value="">Todos</option>
            <option value="activo">Activo</option>
            <option value="inactivo">Inactivo</option>
          </select>
          <span class="buscar-label">Creado</span><input type="search" data-bcampo="creado_en">
          <span class="buscar-label">ID Cliente</span><input type="search" data-bcampo="id_cliente" inputmode="numeric" pattern="[0-9]*">
          <span class="buscar-label">ID Cobrador</span><input type="search" data-bcampo="id_cobrador" inputmode="numeric" pattern="[0-9]*">
          <span class="buscar-label">Foto</span><input type="search" data-bcampo="foto">
          <span class="buscar-label">Archivo</span><input type="search" data-bcampo="archivo">
        </div>
        <div class="busqueda-acciones">
          <button type="button" class="btn-buscar" data-buscar="zona">Buscar</button>
          <button type="button" class="btn-limpiar-buscar" data-limpiar-buscar="zona">Limpiar</button>
        </div>
      </form>
      <table id="tablaZona" style="display:none">
        <thead>
          <tr>
            <th>ID</th><th>Descripción</th><th>Estado</th><th>Creado</th>
            <th>ID Cliente</th><th>ID Cobrador</th><th>Foto</th><th>Archivos</th>
          </tr>
        </thead>
        <tbody></tbody>
      </table>
      <div class="paginacion" data-tabla="zona"></div>
    </div>

    <div class="tab-panel" id="panelHistorial" style="display:none">
      <button type="button" class="btn-toggle-buscar" data-toggle-buscar="historial">🔍 Buscar</button>
      <button type="button" class="btn-exportar-pdf" data-tabla="historial">⬇ Exportar PDF</button>
      <button type="button" class="btn-exportar-csv" data-tabla="historial">⬇ Datos CSV</button>
      <button type="button" class="btn-exportar-excel" data-tabla="historial">⬇ Datos Excel</button>
      <form class="buscar-form" data-buscar-form="historial" onsubmit="return false" style="display:none">
        <div class="buscar-fila">
          <span class="buscar-label">Fecha</span><input type="search" data-bcampo="creado_en">
          <span class="buscar-label">Acción</span><input type="search" data-bcampo="accion">
          <span class="buscar-label">Tabla</span><input type="search" data-bcampo="tabla">
          <span class="buscar-label">Campo</span><input type="search" data-bcampo="campo">
          <span class="buscar-label">Detalle</span><input type="search" data-bcampo="detalle">
        </div>
        <div class="busqueda-acciones">
          <button type="button" class="btn-buscar" data-buscar="historial">Buscar</button>
          <button type="button" class="btn-limpiar-buscar" data-limpiar-buscar="historial">Limpiar</button>
        </div>
      </form>
      <table id="tablaHistorial" style="display:none">
        <thead>
          <tr><th>Fecha/Hora</th><th>Acción</th><th>Tabla</th><th>Campo</th><th>Detalle</th></tr>
        </thead>
        <tbody></tbody>
      </table>
      <div class="paginacion" data-tabla="historial"></div>
    </div>
  </div>

  <div id="lightbox" style="display:none">
    <img id="lightboxImg" alt="foto">
    <p id="lightboxClose">Cerrar (X)</p>
  </div>

  <div id="modalArchivos" style="display:none">
    <div class="modal-caja">
      <input type="file" id="inputArchivo" accept=".doc,.docx,.pdf">
      <select id="tipoArchivo">
        <option value="word">Word</option>
        <option value="pdf">PDF</option>
      </select>
      <button type="button" id="btnSubirArchivo">Subir archivo</button>
      <div id="barraProgreso" style="display:none">
        <div id="barraProgresoFill" style="width:0%"></div>
      </div>
      <p id="estadoArchivo"></p>
      <div class="filtro-archivos" id="filtroArchivos">
        <button type="button" class="filtro-archivos-btn activo" data-filtro="todos">Todos (<span data-conteo="todos">0</span>)</button>
        <button type="button" class="filtro-archivos-btn" data-filtro="pdf">PDF (<span data-conteo="pdf">0</span>)</button>
        <button type="button" class="filtro-archivos-btn" data-filtro="word">Word (<span data-conteo="word">0</span>)</button>
      </div>
      <div id="listaArchivos"></div>
      <button type="button" id="btnCerrarArchivos">Cerrar</button>
    </div>
  </div>

  <div id="modalMetadatos" style="display:none">
    <div class="modal-caja">
      <h3>Información del archivo</h3>
      <div id="contenidoMetadatos"></div>
      <button type="button" id="btnCerrarMetadatos">Cerrar</button>
    </div>
  </div>

  <div id="modalImpresion" style="display:none">
    <div class="modal-caja modal-impresion">
      <div id="previewImpresion"></div>
      <div class="impresion-acciones">
        <button type="button" class="btn-imprimir">🖨 Imprimir / Guardar PDF</button>
        <button type="button" class="btn-cerrar-impresion">Cancelar</button>
      </div>
    </div>
  </div>

  <div id="areaImpresion"></div>

  <script>
const apiUrl = "{{ url('/api') }}";
const resultado = document.getElementById("resultado");

let timeoutMensaje = null;
function mostrarMensaje(texto, color = "#333", ms = 4000) {
  resultado.textContent = texto;
  resultado.style.color = color;
  clearTimeout(timeoutMensaje);
  timeoutMensaje = setTimeout(() => { resultado.textContent = ""; }, ms);
}

function actualizarReloj() {
  const ahora = new Date();
  const fecha = ahora.toLocaleDateString("es-ES", { weekday: "long", day: "numeric", month: "long", year: "numeric" });
  document.getElementById("relojFecha").textContent = fecha.charAt(0).toUpperCase() + fecha.slice(1);
  document.getElementById("relojHora").textContent = ahora.toLocaleTimeString("es-ES", { hourCycle: "h23" });
}
actualizarReloj();
setInterval(actualizarReloj, 1000);

async function registrarHistorial(accion, tabla, detalle) {
  const body = new URLSearchParams();
  body.append("accion", accion);
  body.append("tabla", tabla || "");
  body.append("detalle", detalle);
  try {
    await fetch(apiUrl + "?tabla=historial", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: body.toString()
    });
  } catch (err) {
    console.error("No se pudo registrar el historial:", err);
  }

  if (accion === "tab" && tabla === "historial") {
    return;
  }
  const panel = document.getElementById("panelHistorial");
  if (panel && panel.style.display === "block") {
    cargar("historial");
  }
}

function escapar(texto) {
  return String(texto ?? "").replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;");
}

function fotoNombre(input) {
  const span = input.form.querySelector(".foto-nombre");
  if (!span) return;
  if (input.files && input.files.length) {
    span.textContent = input.files[0].name;
    span.hidden = false;
    const nomForm = String(input.form.id).replace("form", "").toLowerCase();
    registrarHistorial("subir_imagen", nomForm, "Se seleccionó la imagen " + input.files[0].name);
  } else {
    span.textContent = "";
    span.hidden = true;
  }
}

const columnas = {
  cliente: ["id_cliente", "nombre", "documento", "celular", "dirección", "estado", "creado_en", "foto", "archivos"],
  cobrador: ["id_cobrador", "nombre", "estado", "creado_en", "foto", "archivos"],
  zona: ["id_zona", "descripcion", "estado", "creado_en", "id_cliente", "id_cobrador", "foto", "archivos"],
  historial: ["creado_en", "accion", "tabla", "campo", "detalle"]
};

const idHidden = {
  cliente: "id_cliente",
  cobrador: "id_cobrador",
  zona: "id_zona",
  historial: "id"
};

const campos = {
  cliente: [
    { form: "nombre", db: "nombre" },
    { form: "documento", db: "documento" },
    { form: "celular", db: "celular" },
    { form: "direccion", db: "dirección" }
  ],
  cobrador: [{ form: "nombre", db: "nombre" }],
  zona: [{ form: "descripcion", db: "descripcion" }]
};

const cache = {};
const mostrarInactivos = { cliente: false, cobrador: false, zona: false, historial: false };
const editandoId = { cliente: null, cobrador: null, zona: null, historial: null };
const pagInfo = { cliente: { pag: 1, paginas: 1, total: 0 }, cobrador: { pag: 1, paginas: 1, total: 0 }, zona: { pag: 1, paginas: 1, total: 0 }, historial: { pag: 1, paginas: 1, total: 0 } };
const busqueda = { cliente: {}, cobrador: {}, zona: {}, historial: {} };
const LIMITE = 25;

function cap(str) {
  return str.charAt(0).toUpperCase() + str.slice(1);
}

function filasVisibles(tabla) {
  const filas = cache[tabla] || [];
  if (mostrarInactivos[tabla] || !columnas[tabla].includes("estado")) {
    return filas;
  }
  return filas.filter((fila) => fila.estado !== "0");
}

function render(tabla) {
  const tablaEl = document.getElementById("tabla" + cap(tabla));
  const idKey = idHidden[tabla];

  const filas = filasVisibles(tabla).map((fila) => {
    const id = fila[idKey];
    const enEdicion = String(editandoId[tabla]) === String(id);
    const celdas = columnas[tabla].map((col) => {
      if (col === "estado") {
        return fila[col] === "1" ? "Activo" : "Inactivo";
      }
      if (col === "foto") {
        if (fila.tiene_foto === "1") {
          const url = apiUrl + "?tabla=" + tabla + "&foto=" + id + "&v=" + Date.now();
          return "<button type='button' class='btn-ver-foto' data-tabla='" + tabla + "' data-id='" + id + "' data-foto-url='" + url + "'>Ver foto</button>";
        }
        return "<span class='sin-foto'>Sin foto</span>";
      }
      if (col === "archivos") {
        const n = Number(fila.n_archivos || 0);
        const nombreReg = fila.nombre || fila.descripcion || ("ID " + id);
        return "<button type='button' class='btn-archivos' data-tabla='" + tabla + "' data-id='" + id + "' data-nombre='" + escapar(nombreReg) + "'>Archivos (" + n + ")</button>";
      }
      return escapar(fila[col]);
    });
    const boton = (tabla === "historial")
      ? ""
      : "<td>" + (enEdicion
          ? "<button type='button' class='btn-cancelar' data-cancelar='" + tabla + ":" + id + "'>Cancelar edición</button>"
          : "<button type='button' data-editar='" + tabla + ":" + id + "'>Editar</button>") + "</td>";
    return "<tr class='" + (enEdicion ? "fila-editando" : "") + "'>" + celdas.map((c) => "<td>" + c + "</td>").join("") + boton + "</tr>";
  }).join("");

  tablaEl.querySelector("tbody").innerHTML = filas;
  const panel = document.getElementById("panel" + cap(tabla));
  tablaEl.style.display = (panel && panel.style.display !== "none") ? "block" : "none";
  dibujarPaginacion(tabla);
}

function dibujarPaginacion(tabla) {
  const nav = document.querySelector('.paginacion[data-tabla="' + tabla + '"]');
  if (!nav) return;
  const p = pagInfo[tabla];
  if (p.paginas <= 1) {
    nav.innerHTML = "";
    return;
  }
  const span = (label, pag, extraClase) =>
    "<button type='button' class='btn-pag " + (extraClase || "") + "' data-tabla='" + tabla + "' data-pag='" + pag + "'" + (pag < 1 || pag > p.paginas ? " disabled" : "") + ">" + label + "</button>";
  let html = span("&laquo;", p.pag - 1);
  const desde = Math.max(1, p.pag - 4);
  const hasta = Math.min(p.paginas, p.pag + 4);
  for (let i = desde; i <= hasta; i++) {
    html += span(i, i, i === p.pag ? "active" : "");
  }
  html += span("&raquo;", p.pag + 1);
  html += "<span class='pag-total'> Total " + p.total + "</span>";
  nav.innerHTML = html;
}

async function cargar(tabla, pagina) {
  resultado.textContent = "Espere por favor...";
  resultado.style.color = "#333";
  pagina = pagina || (pagInfo[tabla] ? pagInfo[tabla].pag : 1);
  const mostrarInact = mostrarInactivos[tabla] || !columnas[tabla].includes("estado");
  let url = apiUrl + "?tabla=" + tabla + "&pagina=" + pagina + "&limite=" + LIMITE + "&v=" + Date.now();
  if (!mostrarInact && tabla !== "historial") {
    url += "&solo_activos=1";
  }
  const opciones = { method: "GET" };
  const filtros = busqueda[tabla];
  if (Object.keys(filtros || {}).length) {
    opciones.method = "POST";
    opciones.headers = { "Content-Type": "application/json" };
    opciones.body = JSON.stringify(filtros);
  }
  let response;
  try {
    response = await fetch(url, opciones);
  } catch (err) {
    resultado.textContent = "";
    registrarHistorial("error", tabla, "Error de conexión al cargar");
    mostrarMensaje("Error de conexión al cargar", "red");
    return;
  }
  const data = await response.json();

  if (data.status !== "ok") {
    resultado.textContent = "";
    registrarHistorial("error", tabla, data.message || "Error al cargar");
    mostrarMensaje(data.message || "Error al cargar", "red");
    return;
  }

  cache[tabla] = data.data;
  pagInfo[tabla] = { pag: data.pagina || pagina, paginas: data.paginas || 1, total: data.total || 0 };
  render(tabla);
  if (resultado.textContent === "Espere por favor...") {
    resultado.textContent = "";
  }
}

async function cargarPaginaDe(tabla, id) {
  let response;
  try {
    response = await fetch(apiUrl + "?tabla=" + tabla + "&buscar=" + id + "&limite=" + LIMITE + "&v=" + Date.now());
  } catch (err) {
    return false;
  }
  const data = await response.json();
  if (data.status !== "ok") return false;
  cache[tabla] = data.data;
  pagInfo[tabla] = { pag: data.pagina || 1, paginas: data.paginas || 1, total: data.total || 0 };
  render(tabla);
  return true;
}

function resetForm(tabla) {
  const form = document.getElementById("form" + cap(tabla));
  form.reset();
  form.elements["estado"].hidden = true;
  delete form.dataset.editando;
  const inputFoto = form.querySelector('input[type="file"][name="foto"]');
  const nombreFoto = form.querySelector(".foto-nombre");
  if (inputFoto) {
    inputFoto.value = "";
  }
  if (nombreFoto) {
    nombreFoto.textContent = "";
    nombreFoto.hidden = true;
  }
  const btnEliminarFoto = form.querySelector(".btn-eliminar-foto");
  if (btnEliminarFoto) {
    btnEliminarFoto.hidden = true;
  }
}

function leerBase64(archivo) {
  return new Promise((resolver, rechazar) => {
    const lector = new FileReader();
    lector.onload = () => resolver(lector.result);
    lector.onerror = rechazar;
    lector.readAsDataURL(archivo);
  });
}

function editarFila(tabla, id) {
  const fila = (cache[tabla] || []).find((r) => String(r[idHidden[tabla]]) === String(id));
  if (!fila) {
    cargarPaginaDe(tabla, id).then((ok) => {
      if (ok) {
        const f2 = (cache[tabla] || []).find((r) => String(r[idHidden[tabla]]) === String(id));
        if (f2) {
          editarFilaEnCache(tabla, f2);
        }
      }
    });
    return;
  }
  editarFilaEnCache(tabla, fila);
}

function editarFilaEnCache(tabla, fila) {
  const id = fila[idHidden[tabla]];

  const form = document.getElementById("form" + cap(tabla));

  campos[tabla].forEach((cfg) => {
    form.elements[cfg.form].value = fila[cfg.db] ?? "";
  });
  form.elements["estado"].value = fila.estado;
  form.elements["estado"].hidden = false;

  const inputFoto = form.querySelector('input[type="file"][name="foto"]');
  const nombreFoto = form.querySelector(".foto-nombre");
  if (inputFoto) {
    inputFoto.value = "";
  }
  if (nombreFoto) {
    if (String(fila.tiene_foto) === "1") {
      nombreFoto.textContent = fila.nombre_foto || ("foto_" + id + ".img");
      nombreFoto.hidden = false;
    } else {
      nombreFoto.textContent = "";
      nombreFoto.hidden = true;
    }
  }

  const btnEliminarFoto = form.querySelector(".btn-eliminar-foto");
  if (btnEliminarFoto) {
    btnEliminarFoto.hidden = String(fila.tiene_foto) !== "1";
  }

  const idEl = form.elements[idHidden[tabla]];
  if (idEl) {
    idEl.value = fila[idHidden[tabla]];
  }
  form.dataset.editando = "1";

  editandoId[tabla] = id;
  render(tabla);

  registrarHistorial("iniciar_edicion", tabla, "Se inició la edición de la fila ID " + id + " en " + tabla);
  mostrarMensaje("Editando registro ID " + id + " - ajusta y pulsa Guardar");
}

function cancelarEdicion(tabla) {
  resetForm(tabla);
  editandoId[tabla] = null;
  render(tabla);
  registrarHistorial("cancelar_edicion", tabla, "Se canceló la edición");
  mostrarMensaje("Edición cancelada");
}

function mostrarTab(tabla) {
  const panel = document.getElementById("panel" + cap(tabla));

  if (panel.style.display === "block") {
    panel.style.display = "none";
    document.querySelectorAll(".tab").forEach((t) => t.classList.remove("active"));
    registrarHistorial("tab", tabla, "Se ocultó la pestaña " + tabla);
    return;
  }

  document.querySelectorAll(".tab").forEach((t) => t.classList.toggle("active", t.dataset.tab === tabla));
  document.querySelectorAll(".tab-panel").forEach((p) => {
    p.style.display = "none";
  });
  panel.style.display = "block";
  registrarHistorial("tab", tabla, "Se mostró la pestaña " + tabla);
  cargar(tabla);
}

document.querySelectorAll(".tab").forEach((btn) => {
  btn.addEventListener("click", () => mostrarTab(btn.dataset.tab));
});

document.querySelectorAll(".chk-inactivos").forEach((cb) => {
  cb.addEventListener("change", () => {
    mostrarInactivos[cb.dataset.tabla] = cb.checked;
    pagInfo[cb.dataset.tabla].pag = 1;
    cargar(cb.dataset.tabla, 1);
  });
});

function recogerFiltros(tabla) {
  const form = document.querySelector('.buscar-form[data-buscar-form="' + tabla + '"]');
  if (!form) return {};
  const filtros = {};
  form.querySelectorAll("[data-bcampo]").forEach((inp) => {
    const v = inp.value.trim();
    if (v) filtros[inp.dataset.bcampo] = v;
  });
  return filtros;
}

document.querySelectorAll('.buscar-fila input[inputmode="numeric"]').forEach((inp) => {
  inp.addEventListener("input", () => {
    inp.value = inp.value.replace(/\D/g, "");
  });
});

document.querySelectorAll(".btn-toggle-buscar").forEach((btn) => {
  btn.addEventListener("click", () => {
    const tabla = btn.dataset.toggleBuscar;
    const form = document.querySelector('.buscar-form[data-buscar-form="' + tabla + '"]');
    if (form) {
      form.style.display = form.style.display === "none" ? "" : "none";
    }
  });
});

document.querySelectorAll(".buscar-form").forEach((form) => {
  form.addEventListener("submit", () => {
    const tabla = form.dataset.buscarForm;
    busqueda[tabla] = recogerFiltros(tabla);
    pagInfo[tabla].pag = 1;
    cargar(tabla, 1);
  });
});

document.querySelectorAll(".btn-buscar").forEach((btn) => {
  btn.addEventListener("click", () => {
    const tabla = btn.dataset.buscar;
    busqueda[tabla] = recogerFiltros(tabla);
    pagInfo[tabla].pag = 1;
    cargar(tabla, 1);
    registrarHistorial("tab", tabla, "Se buscó en " + tabla);
  });
});

document.querySelectorAll(".btn-limpiar-buscar").forEach((btn) => {
  btn.addEventListener("click", () => {
    const tabla = btn.dataset.limpiarBuscar;
    const form = document.querySelector('.buscar-form[data-buscar-form="' + tabla + '"]');
    if (form) {
      form.querySelectorAll("[data-bcampo]").forEach((inp) => { inp.value = ""; });
    }
    busqueda[tabla] = {};
    pagInfo[tabla].pag = 1;
    cargar(tabla, 1);
  });
});

document.querySelectorAll(".paginacion").forEach((nav) => {
  nav.addEventListener("click", (e) => {
    const btn = e.target.closest(".btn-pag");
    if (!btn || btn.disabled) return;
    if (btn.dataset.pag && btn.dataset.pag !== (pagInfo[btn.dataset.tabla].pag + "")) {
      cargar(btn.dataset.tabla, parseInt(btn.dataset.pag, 10));
    }
  });
});

document.querySelectorAll(".btn-limpiar").forEach((btn) => {
  btn.addEventListener("click", () => {
    const tabla = btn.dataset.limpiar;
    resetForm(tabla);
    editandoId[tabla] = null;
    render(tabla);
    registrarHistorial("limpiar", tabla, "Se limpiaron los campos de " + tabla);
    mostrarMensaje("Campos limpiados");
  });
});

document.querySelectorAll("[data-subir-foto]").forEach((btn) => {
  btn.addEventListener("click", () => {
    const input = btn.closest("form").querySelector('input[type="file"][name="foto"]');
    if (input) input.click();
  });
});

document.querySelectorAll("table tbody").forEach((tbody) => {
  tbody.addEventListener("click", (e) => {
    const btnFoto = e.target.closest(".btn-ver-foto");
    if (btnFoto) {
      if (document.getElementById("lightbox").style.display === "flex") {
        cerrarLightbox();
      } else {
        document.getElementById("lightboxImg").src = btnFoto.dataset.fotoUrl;
        document.getElementById("lightbox").style.display = "flex";
        document.querySelectorAll(".btn-ver-foto").forEach((b) => { b.textContent = "Ver foto"; });
        btnFoto.textContent = "Ocultar foto";
        registrarHistorial("ver_imagen", btnFoto.dataset.tabla, "Se vio la imagen del registro ID " + btnFoto.dataset.id + " de " + btnFoto.dataset.tabla);
      }
      return;
    }

    const btnArchivos = e.target.closest(".btn-archivos");
    if (btnArchivos) {
      abrirModalArchivos(btnArchivos.dataset.tabla, btnArchivos.dataset.id, btnArchivos.dataset.nombre);
      return;
    }

    const btnCancelar = e.target.closest("[data-cancelar]");
    if (btnCancelar) {
      const [tabla, id] = btnCancelar.dataset.cancelar.split(":");
      cancelarEdicion(tabla);
      return;
    }

    const btnEditar = e.target.closest("[data-editar]");
    if (btnEditar) {
      const [tabla, id] = btnEditar.dataset.editar.split(":");
      editarFila(tabla, id);
      return;
    }
  });
});

async function consultarDniApi(inputDni, inputNombre, btn) {
  const dni = (inputDni.value || "").trim();
  const tabla = btn.dataset.tabla;
  if (!/^\d{8}$/.test(dni)) {
    mostrarMensaje("El DNI debe tener 8 dígitos", "#d25");
    registrarHistorial("error", tabla, "DNI '" + dni + "' no tiene 8 dígitos");
    return;
  }
  if (inputNombre && String(inputNombre.value || "").trim() !== "") {
    if (!confirm("El nombre ya tiene un valor. ¿Sobrescribirlo con el de la consulta?")) {
      mostrarMensaje("Consulta cancelada; el nombre se mantiene", "#b7a000");
      registrarHistorial("dni", tabla, "Consulta DNI cancelada para " + dni + "; se mantiene el nombre");
      return;
    }
  }
  btn.disabled = true;
  const textoOriginal = btn.textContent;
  btn.textContent = "Consultando...";
  mostrarMensaje("Consultando DNI " + dni + "...", "#38b");
  registrarHistorial("dni", tabla, "Consultando DNI " + dni);
  try {
    const r = await fetch(apiUrl + "?tabla=" + encodeURIComponent(tabla) + "&consultarDni=" + encodeURIComponent(dni) + "&v=" + Date.now());
    const data = await r.json();
    if (data.status !== "ok" || !data.data) {
      mostrarMensaje((data.message || "No se encontró el DNI"), "#d25");
      registrarHistorial("error", tabla, "DNI " + dni + " no encontrado: " + (data.message || "No se encontró el DNI"));
      return;
    }
    const d = data.data;
    const nombreCompleto = [d.nombres, d.apellido_paterno, d.apellido_materno].filter(Boolean).join(" ").trim();
    if (nombreCompleto && inputNombre) {
      inputNombre.value = nombreCompleto;
    }
    mostrarMensaje("DNI encontrado: " + (nombreCompleto || dni), "#283");
    registrarHistorial("dni", tabla, "DNI " + dni + " consultado: " + (nombreCompleto || dni));
  } catch (err) {
    mostrarMensaje("No se pudo consultar el DNI. Revisa la conexión", "#d25");
    registrarHistorial("error", tabla, "Fallo al consultar DNI " + dni + ": revisar conexión");
  } finally {
    btn.disabled = false;
    btn.textContent = textoOriginal;
  }
}

document.addEventListener("click", (e) => {
  const btnConsultarDni = e.target.closest(".btn-consultar-dni");
  if (!btnConsultarDni) return;
  const form = btnConsultarDni.closest("form");
  if (!form) return;
  const inputDni = form.querySelector(".dni-consulta");
  const inputNombre = form.elements[btnConsultarDni.dataset.campoNombre];
  consultarDniApi(inputDni, inputNombre, btnConsultarDni);
});

document.querySelectorAll(".btn-eliminar-foto").forEach((btn) => {
  btn.addEventListener("click", async () => {
    const tabla = btn.dataset.eliminarFoto;
    const form = document.getElementById("form" + cap(tabla));
    const id = form.elements[idHidden[tabla]].value;
    if (!id) return;
    if (!confirm("¿Eliminar la foto de este registro?")) return;
    try {
      const r = await fetch(apiUrl + "?tabla=" + tabla + "&foto_eliminar=" + encodeURIComponent(id), { method: "DELETE" });
      const data = await r.json();
      if (data.status === "ok") {
        registrarHistorial("editar", tabla, "Se eliminó la foto del registro ID " + id + " de " + tabla);
        resetForm(tabla);
        editandoId[tabla] = null;
        mostrarMensaje(data.message, "green");
        cargar(tabla);
      } else {
        registrarHistorial("error", tabla, data.message || "Error al eliminar foto");
        mostrarMensaje(data.message || "Error al eliminar foto", "red");
      }
    } catch (err) {
      mostrarMensaje("Error de conexión al eliminar la foto", "red");
    }
  });
});

function cerrarLightbox() {
  document.getElementById("lightbox").style.display = "none";
  document.querySelectorAll(".btn-ver-foto").forEach((b) => { b.textContent = "Ver foto"; });
}

document.getElementById("lightbox").addEventListener("click", (e) => {
  if (e.target.id === "lightbox" || e.target.id === "lightboxClose") {
    cerrarLightbox();
  }
});

let archivoContexto = null;

function abrirModalArchivos(tabla, id, nombre) {
  archivoContexto = { tabla: tabla, id: id, nombre: nombre };
  document.getElementById("modalArchivos").style.display = "flex";
  document.getElementById("inputArchivo").value = "";
  document.getElementById("estadoArchivo").textContent = "";
  document.getElementById("barraProgreso").style.display = "none";
  cargarListaArchivos();
  registrarHistorial("abrir_archivos", tabla, "Se abrió la ventana de archivos del registro ID " + id + " de " + tabla);
}

function cerrarModalArchivos() {
  const ctx = archivoContexto;
  document.getElementById("modalArchivos").style.display = "none";
  if (ctx) {
    registrarHistorial("cerrar_archivos", ctx.tabla, "Se cerró la ventana de archivos del registro ID " + ctx.id + " de " + ctx.tabla);
    cargar(ctx.tabla);
  }
  archivoContexto = null;
}

let filtroArchivos = "todos";
let listaCompletaArchivos = [];

async function cargarListaArchivos() {
  const cont = document.getElementById("listaArchivos");
  cont.innerHTML = "Cargando...";
  filtroArchivos = "todos";
  actualizarBtnFiltro();
  try {
    const r = await fetch(apiUrl + "?tabla=" + archivoContexto.tabla + "&lista=" + archivoContexto.id + "&v=" + Date.now());
    const data = await r.json();
    if (data.status !== "ok") {
      cont.innerHTML = "Error al cargar";
      return;
    }
    listaCompletaArchivos = data.data;
    const conteo = { todos: listaCompletaArchivos.length, pdf: 0, word: 0 };
    listaCompletaArchivos.forEach((a) => { if (a.tipo === "pdf") conteo.pdf++; else if (a.tipo === "word") conteo.word++; });
    Object.entries(conteo).forEach(([k, v]) => {
      const el = document.querySelector('.filtro-archivos span[data-conteo="' + k + '"]');
      if (el) el.textContent = v;
    });
    renderListaArchivos();
  } catch (err) {
    cont.innerHTML = "Error de conexión";
  }
}

function renderListaArchivos() {
  const cont = document.getElementById("listaArchivos");
  const listado = listaCompletaArchivos.filter((a) =>
    filtroArchivos === "todos" || a.tipo === filtroArchivos
  );
  if (!listado.length) {
    cont.innerHTML = "<p>Sin archivos.</p>";
    return;
  }
  cont.innerHTML = listado.map((a) =>
    "<div class='archivo-fila'>" +
      "<button type='button' class='btn-ver-archivo' data-id='" + a.id_archivo + "' data-tipo='" + a.tipo + "'>Ver</button>" +
      "<button type='button' class='btn-descargar' data-id='" + a.id_archivo + "'>" + escapar(a.nombre_archivo) + " (" + (a.tamano_bytes / 1048576).toFixed(1) + " MB)</button>" +
      "<button type='button' class='btn-eliminar-archivo' data-id='" + a.id_archivo + "' data-nombre='" + escapar(a.nombre_archivo) + "'>Eliminar</button>" +
    "</div>"
  ).join("");
}

function actualizarBtnFiltro() {
  document.querySelectorAll(".filtro-archivos-btn").forEach((b) => {
    b.classList.toggle("activo", b.dataset.filtro === filtroArchivos);
  });
  renderListaArchivos();
}

function formatBytes(bytes) {
  if (bytes >= 1048576) return (bytes / 1048576).toFixed(1) + " MB";
  if (bytes >= 1024) return (bytes / 1024).toFixed(1) + " KB";
  return bytes + " B";
}

async function subirArchivo() {
  const input = document.getElementById("inputArchivo");
  const archivo = input.files && input.files[0];
  if (!archivo) {
    mostrarMensaje("Selecciona un archivo primero", "red");
    return;
  }
  const tipo = document.getElementById("tipoArchivo").value;
  const ext = (archivo.name.split(".").pop() || "").toLowerCase();
  if (tipo === "pdf" && ext !== "pdf") {
    mostrarMensaje("El tipo seleccionado es PDF pero el archivo es ." + ext, "red");
    return;
  }
  if (tipo === "word" && !["doc", "docx"].includes(ext)) {
    mostrarMensaje("El tipo seleccionado es Word pero el archivo es ." + ext, "red");
    return;
  }

  const TAMANO_CHUNK = 5 * 1024 * 1024;
  const token = archivoContexto.tabla + "_" + archivoContexto.id + "_" + Date.now();
  const total = Math.ceil(archivo.size / TAMANO_CHUNK);

  document.getElementById("btnSubirArchivo").disabled = true;
  document.getElementById("barraProgreso").style.display = "block";
  document.getElementById("estadoArchivo").textContent = "Subiendo 0%...";

  for (let i = 0; i < total; i++) {
    const inicio = i * TAMANO_CHUNK;
    const trozo = archivo.slice(inicio, inicio + TAMANO_CHUNK);
    const fd = new FormData();
    fd.append("accion", "chunk");
    fd.append("token", token);
    fd.append("tabla", archivoContexto.tabla);
    fd.append("id_registro", archivoContexto.id);
    fd.append("archivo", trozo, "chunk");

    const r = await fetch(apiUrl + "?tabla=archivo", { method: "POST", body: fd });
    const data = await r.json();
    if (data.status !== "ok") {
      document.getElementById("estadoArchivo").textContent = "Error al subir chunk " + (i + 1) + ": " + data.message;
      document.getElementById("btnSubirArchivo").disabled = false;
      return;
    }
    const pct = Math.round(((i + 1) / total) * 100);
    document.getElementById("barraProgresoFill").style.width = pct + "%";
    document.getElementById("estadoArchivo").textContent = "Subiendo " + pct + "%...";
  }

  const fdFinal = new FormData();
  fdFinal.append("accion", "finalize");
  fdFinal.append("token", token);
  fdFinal.append("tabla", archivoContexto.tabla);
  fdFinal.append("id_registro", archivoContexto.id);
  fdFinal.append("tipo", tipo);
  fdFinal.append("nombre_archivo", archivo.name);

  const rf = await fetch(apiUrl + "?tabla=archivo", { method: "POST", body: fdFinal });
  const dataF = await rf.json();
  document.getElementById("btnSubirArchivo").disabled = false;
  if (dataF.status !== "ok") {
    document.getElementById("estadoArchivo").textContent = "Error al finalizar: " + dataF.message;
    return;
  }

  document.getElementById("estadoArchivo").textContent = "Archivo subido: " + archivo.name + " (" + formatBytes(archivo.size) + ")";
  registrarHistorial("archivo", archivoContexto.tabla, "Se subió el archivo " + archivo.name + " al registro ID " + archivoContexto.id + " de " + archivoContexto.tabla);
  cargarListaArchivos();
}

async function eliminarArchivo(id, nombre) {
  if (!confirm("¿Eliminar el archivo " + nombre + "?")) {
    return;
  }
  const r = await fetch(apiUrl + "?tabla=archivo&archivo=" + id, { method: "DELETE" });
  const data = await r.json();
  if (data.status === "ok") {
    mostrarMensaje("Archivo eliminado", "green");
    cargarListaArchivos();
  } else {
    mostrarMensaje(data.message || "No se pudo eliminar", "red");
  }
}

function abrirNuevaPestana(url) {
  const a = document.createElement("a");
  a.href = url;
  a.target = "_blank";
  a.rel = "noopener";
  document.body.appendChild(a);
  a.click();
  a.remove();
}

async function verArchivo(id, tipo) {
  if (tipo === "pdf") {
    abrirNuevaPestana(apiUrl + "?tabla=archivo&archivo=" + id + "&ver=1&v=" + Date.now());
    registrarHistorial("archivo", archivoContexto.tabla, "Se abrió el PDF ID " + id + " en el visor");
    return;
  }
  try {
    const r = await fetch(apiUrl + "?tabla=archivo&archivo=" + id + "&ver=1&v=" + Date.now());
    const data = await r.json();
    if (data.status !== "ok") {
      mostrarMensaje(data.message || "No se pudo ver el archivo", "red");
      return;
    }
    const m = data.data;
    const tipoTexto = m.tipo === "pdf" ? "PDF" : "Word";
    document.getElementById("contenidoMetadatos").innerHTML =
      "<p><strong>Nombre:</strong> " + escapar(m.nombre_archivo) + "</p>" +
      "<p><strong>Tipo:</strong> " + tipoTexto + "</p>" +
      "<p><strong>Tamaño:</strong> " + formatBytes(m.tamano_bytes) + "</p>" +
      "<p><strong>Subido:</strong> " + escapar(m.creado_en) + "</p>";
    document.getElementById("modalMetadatos").style.display = "flex";
    registrarHistorial("archivo", archivoContexto.tabla, "Se vieron los datos del archivo Word ID " + id);
  } catch (err) {
    mostrarMensaje("Error de conexión al ver el archivo", "red");
  }
}

document.getElementById("filtroArchivos").addEventListener("click", (e) => {
  const btn = e.target.closest(".filtro-archivos-btn");
  if (!btn) return;
  filtroArchivos = btn.dataset.filtro;
  actualizarBtnFiltro();
});

document.getElementById("listaArchivos").addEventListener("click", (e) => {
  const btnVer = e.target.closest(".btn-ver-archivo");
  if (btnVer) {
    verArchivo(btnVer.dataset.id, btnVer.dataset.tipo);
    return;
  }
  const btnDesc = e.target.closest(".btn-descargar");
  if (btnDesc) {
    abrirNuevaPestana(apiUrl + "?tabla=archivo&archivo=" + btnDesc.dataset.id + "&v=" + Date.now());
    return;
  }
  const btnElim = e.target.closest(".btn-eliminar-archivo");
  if (btnElim) {
    eliminarArchivo(btnElim.dataset.id, btnElim.dataset.nombre);
  }
});

document.getElementById("btnCerrarMetadatos").addEventListener("click", () => {
  document.getElementById("modalMetadatos").style.display = "none";
});
document.getElementById("modalMetadatos").addEventListener("click", (e) => {
  if (e.target.id === "modalMetadatos") {
    document.getElementById("modalMetadatos").style.display = "none";
  }
});

document.getElementById("btnSubirArchivo").addEventListener("click", subirArchivo);
document.getElementById("btnCerrarArchivos").addEventListener("click", cerrarModalArchivos);
document.getElementById("modalArchivos").addEventListener("click", (e) => {
  if (e.target.id === "modalArchivos") {
    cerrarModalArchivos();
  }
});

async function insertar(tabla, form) {
  const formData = new FormData(form);
  formData.append("tabla", tabla);

  const response = await fetch(apiUrl, {
    method: "POST",
    body: formData
  });

  const data = await response.json();
  manejarRespuesta(tabla, data, form);
}

async function actualizar(tabla, form) {
  const idKey = idHidden[tabla];
  const body = {};
  body[idKey] = form.elements[idKey].value;
  campos[tabla].forEach((cfg) => {
    body[cfg.db] = form.elements[cfg.form].value;
  });
  body.estado = form.elements["estado"].value;

  const inputFoto = form.querySelector('input[type="file"][name="foto"]');
  const archivos = inputFoto && inputFoto.files && inputFoto.files.length ? inputFoto.files : null;
  const bodyFinal = archivos
    ? await leerBase64(archivos[0]).then((dataUrl) => { body.foto = dataUrl; body.nombre_foto = archivos[0].name; return body; })
    : body;

  const response = await fetch(apiUrl + "?tabla=" + tabla, {
    method: "PUT",
    headers: { "Content-Type": "application/json" },
    body: JSON.stringify(bodyFinal)
  });

  const data = await response.json();
  manejarRespuesta(tabla, data, form);
}

function manejarRespuesta(tabla, data, form) {
  if (data.status === "ok") {
    mostrarMensaje(data.message, "green");
    editandoId[tabla] = null;
    resetForm(tabla);
    const tablaEl = document.getElementById("tabla" + cap(tabla));
    if (tablaEl.style.display !== "none") {
      cargar(tabla);
    }
  } else {
    registrarHistorial("error", tabla, data.message);
    mostrarMensaje(data.message, "red");
  }
}

function guardar(tabla, form) {
  if (form.dataset.editando === "1") {
    actualizar(tabla, form);
  } else {
    insertar(tabla, form);
  }
}

document.getElementById("formCliente").addEventListener("submit", (e) => { e.preventDefault(); guardar("cliente", e.target); });
document.getElementById("formCobrador").addEventListener("submit", (e) => { e.preventDefault(); guardar("cobrador", e.target); });
document.getElementById("formZona").addEventListener("submit", (e) => { e.preventDefault(); guardar("zona", e.target); });

const PRINT_SLOGAN = "Administra clientes, cobradores, zonas y archivos";
const PRINT_ICONO = "{{ asset('favicon.png') }}";
const PRINT_LABELS = {
  cliente: { id_cliente: "ID", nombre: "Nombre", documento: "Documento", celular: "Celular", "dirección": "Dirección", estado: "Estado", creado_en: "Creado", foto: "Foto", archivos: "Archivos" },
  cobrador: { id_cobrador: "ID", nombre: "Nombre", estado: "Estado", creado_en: "Creado", foto: "Foto", archivos: "Archivos" },
  zona: { id_zona: "ID", descripcion: "Descripción", estado: "Estado", creado_en: "Creado", id_cliente: "ID Cliente", id_cobrador: "ID Cobrador", foto: "Foto", archivos: "Archivos" },
  historial: { creado_en: "Fecha/Hora", accion: "Acción", tabla: "Tabla", campo: "Campo", detalle: "Detalle" }
};
const PRINT_TITULOS = {
  cliente: "Listado de Clientes", cobrador: "Listado de Cobradores", zona: "Listado de Zonas", historial: "Bitácora de Historial"
};
const PRINT_NOMBRES = { cliente: "Cliente", cobrador: "Cobrador", zona: "Zona" };
let ultimaTablaExportada = null;

function encabezadoImpresion() {
  const ahora = new Date();
  const ts = ahora.toLocaleDateString("es-ES", { year: "numeric", month: "long", day: "numeric" }) + " · " + ahora.toLocaleTimeString("es-ES", { hour: "2-digit", minute: "2-digit" });
  return '<div class="print-encabezado">' +
    '<img src="' + PRINT_ICONO + '" alt="" class="print-logo">' +
    '<div><h1>Clientes &amp; Cobranzas</h1><p class="print-sub">' + PRINT_SLOGAN + '</p></div>' +
    '<div class="print-fecha">Generado: ' + ts + '</div>' +
    '</div>';
}

function celdaImpresion(tabla, fila, col) {
  const v = fila[col];
  if (col === "estado") return fila.estado === "1" ? "Activo" : "Inactivo";
  if (col === "foto") return fila.tiene_foto === "1" ? "Sí" : "No";
  if (col === "archivos") return fila.n_archivos || "0";
  return escapar(v === null || v === undefined ? "" : String(v));
}

function abrirPreviewPDF(html) {
  document.getElementById("areaImpresion").innerHTML = html;
  document.getElementById("previewImpresion").innerHTML = html;
  document.getElementById("modalImpresion").style.display = "flex";
}

function cerrarPreviewPDF() {
  document.getElementById("modalImpresion").style.display = "none";
}

async function exportarPDFListado(tabla) {
  try {
    const mostrarInact = mostrarInactivos[tabla] || !columnas[tabla].includes("estado");
    let url = apiUrl + "?tabla=" + tabla + "&limite=10000&v=" + Date.now();
    if (!mostrarInact && tabla !== "historial") {
      url += "&solo_activos=1";
    }
    const opciones = { method: "GET" };
    const filtros = busqueda[tabla];
    if (Object.keys(filtros || {}).length) {
      opciones.method = "POST";
      opciones.headers = { "Content-Type": "application/json" };
      opciones.body = JSON.stringify(filtros);
    }
    const r = await fetch(url, opciones);
    const data = await r.json();
    if (data.status !== "ok") {
      registrarHistorial("error", tabla, data.message || "No se pudo preparar el PDF");
      mostrarMensaje(data.message || "No se pudo preparar el PDF", "red");
      return;
    }
    const filas = data.data || [];
    const cols = columnas[tabla];
    const cuerpo = filas.map((f) => "<tr>" + cols.map((c) => "<td>" + celdaImpresion(tabla, f, c) + "</td>").join("") + "</tr>").join("");
    const filtrosActivos = Object.keys(filtros || {}).length ? " (con filtros aplicados)" : "";
    const html = encabezadoImpresion() +
      '<h2 class="print-titulo">' + PRINT_TITULOS[tabla] + '</h2>' +
      '<p class="print-total">Total: ' + filas.length + ' registros' + filtrosActivos + '</p>' +
      '<table class="print-tabla"><thead><tr>' + cols.map((c) => "<th>" + PRINT_LABELS[tabla][c] + "</th>").join("") + '</tr></thead><tbody>' + cuerpo + '</tbody></table>';
    ultimaTablaExportada = tabla;
    const pluralExport = PRINT_NOMBRES[tabla] ? PRINT_NOMBRES[tabla] + "s" : tabla;
    registrarHistorial("exportar", tabla, "PDF del listado de " + pluralExport + " generado (" + filas.length + " registros)");
    abrirPreviewPDF(html);
  } catch (err) {
    registrarHistorial("error", tabla, "Error de conexión al preparar el PDF");
    mostrarMensaje("Error de conexión al preparar el PDF", "red");
  }
}

function descargarXLS(tabla, cabeceras, filas, conFiltros) {
  const textoCelda = (v) => escapar(v === null || v === undefined ? "" : String(v));
  const ahora = new Date();
  const ts = ahora.toLocaleDateString("es-ES", { year: "numeric", month: "long", day: "numeric" }) + " · " + ahora.toLocaleTimeString("es-ES", { hour: "2-digit", minute: "2-digit" });
  const nCols = cabeceras.length;
  const filaPestana = '<tr><td class="fila-pestana" colspan="' + nCols + '">Pestaña: ' + cap(tabla) + '</td></tr>';
  const filaEncabezado = '<tr><td class="fila-encabezado" colspan="' + nCols + '">' +
    '<div class="head-inner">' +
    '<img src="' + PRINT_ICONO + '" alt="" class="logo">' +
    '<div class="marca"><h1>Clientes &amp; Cobranzas</h1><p>' + PRINT_SLOGAN + '</p></div>' +
    '<div class="fecha">Generado: ' + ts + '</div>' +
    '</div></td></tr>';
  const filaTitulo = '<tr><td class="fila-titulo" colspan="' + nCols + '">' + PRINT_TITULOS[tabla] + '</td></tr>';
  const filaTotal = '<tr><td class="fila-total" colspan="' + nCols + '">Total: ' + filas.length + ' registros' + (conFiltros ? " (con filtros aplicados)" : "") + '</td></tr>';
  const thead = "<tr>" + cabeceras.map((h) => "<th>" + textoCelda(h.etiqueta) + "</th>").join("") + "</tr>";
  const cuerpo = filas.map((f, idx) => {
    const alt = idx % 2 === 1 ? " alt" : "";
    return "<tr>" + cabeceras.map((h) => {
      const c = h.campo;
      let v = f[c];
      if (c === "estado") v = f.estado === "1" ? "Activo" : "Inactivo";
      else if (c === "foto") v = f.tiene_foto === "1" ? "Sí" : "No";
      else if (c === "archivos") v = f.n_archivos || "0";
      return '<td class="dato' + alt + '">' + textoCelda(v) + "</td>";
    }).join("") + "</tr>";
  }).join("");
  const css = [
    "table{border-collapse:collapse;font-family:Arial,Helvetica,sans-serif;font-size:11pt;}",
    "th{background:#0f7a1f;color:#ffffff;padding:5pt 10pt;border:1pt solid #000;text-align:left;font-weight:bold;}",
    "td.dato{padding:4pt 10pt;border:1pt solid #777;}",
    "td.alt{background:#eaf6ee;}",
    ".fila-pestana{background:#0f7a1f;color:#ffffff;font-size:13pt;font-weight:bold;padding:8pt;}",
    ".fila-encabezado{background:#f0f6ff;}",
    ".head-inner{width:100%;}",
    ".fila-encabezado .logo{height:42px;vertical-align:middle;margin-right:10pt;}",
    ".fila-encabezado .marca{display:inline-block;vertical-align:middle;}",
    ".fila-encabezado h1{margin:0;font-size:16pt;color:#0f2c52;}",
    ".fila-encabezado p{margin:2pt 0 0;color:#456;font-size:10pt;}",
    ".fila-encabezado .fecha{float:right;color:#456;font-size:10pt;}",
    ".fila-titulo{font-size:14pt;font-weight:bold;color:#0f2c52;padding:10pt 4pt 2pt;}",
    ".fila-total{font-size:10pt;color:#456;padding:0 4pt 8pt;}"
  ].join("");
  const html =
    '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel">' +
    '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"><meta name="ProgId" content="Excel.Sheet"><style>' + css + '</style></head>' +
    '<body><table id="' + cap(tabla) + '">' +
    filaPestana + filaEncabezado + filaTitulo + filaTotal + thead + cuerpo +
    '</table></body></html>';
  const blob = new Blob(["\uFEFF" + html], { type: "application/vnd.ms-excel;charset=utf-8;" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = tabla + "_" + new Date().toISOString().slice(0, 10) + ".xls";
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

function descargarCSV(tabla, cabeceras, filas) {
  const escapeCsv = (v) => {
    const s = String(v === null || v === undefined ? "" : v);
    return /[";\r\n]/.test(s) ? '"' + s.replace(/"/g, '""') + '"' : s;
  };
  const ahora = new Date();
  const ts = ahora.toLocaleDateString("es-ES", { year: "numeric", month: "long", day: "numeric" }) + " · " + ahora.toLocaleTimeString("es-ES", { hour: "2-digit", minute: "2-digit" });
  const lineas = [
    PRINT_TITULOS[tabla] + " · Generado el " + ts,
    "",
    cabeceras.map((h) => escapeCsv(h.etiqueta)).join(";")
  ];
  filas.forEach((f) => {
    lineas.push(cabeceras.map((h) => {
      const c = h.campo;
      if (c === "estado") return escapeCsv(f.estado === "1" ? "Activo" : "Inactivo");
      if (c === "foto") return escapeCsv(f.tiene_foto === "1" ? "Sí" : "No");
      if (c === "archivos") return escapeCsv(f.n_archivos || "0");
      return escapeCsv(f[c]);
    }).join(";"));
  });
  const blob = new Blob(["\uFEFF" + lineas.join("\r\n")], { type: "text/csv;charset=utf-8;" });
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = tabla + "_" + new Date().toISOString().slice(0, 10) + ".csv";
  document.body.appendChild(a);
  a.click();
  a.remove();
  URL.revokeObjectURL(url);
}

async function exportarDatosCSV(tabla) {
  try {
    const mostrarInact = mostrarInactivos[tabla] || !columnas[tabla].includes("estado");
    let url = apiUrl + "?tabla=" + tabla + "&limite=10000&v=" + Date.now();
    if (!mostrarInact && tabla !== "historial") {
      url += "&solo_activos=1";
    }
    const opciones = { method: "GET" };
    const filtros = busqueda[tabla];
    if (Object.keys(filtros || {}).length) {
      opciones.method = "POST";
      opciones.headers = { "Content-Type": "application/json" };
      opciones.body = JSON.stringify(filtros);
    }
    const r = await fetch(url, opciones);
    const data = await r.json();
    if (data.status !== "ok") {
      registrarHistorial("error", tabla, data.message || "No se pudo exportar los datos");
      mostrarMensaje(data.message || "No se pudo exportar los datos", "red");
      return;
    }
    const filas = data.data || [];
    const cabeceras = columnas[tabla].map((c) => ({ campo: c, etiqueta: PRINT_LABELS[tabla][c] || c }));
    descargarCSV(tabla, cabeceras, filas);
    registrarHistorial("exportar", tabla, "Datos de " + tabla + " exportados a CSV (" + filas.length + " registros)");
    mostrarMensaje("Se exportaron " + filas.length + " registros a CSV", "green");
  } catch (err) {
    registrarHistorial("error", tabla, "Error de conexión al exportar los datos");
    mostrarMensaje("Error de conexión al exportar los datos", "red");
  }
}

async function exportarDatosExcel(tabla) {
  try {
    const mostrarInact = mostrarInactivos[tabla] || !columnas[tabla].includes("estado");
    let url = apiUrl + "?tabla=" + tabla + "&limite=10000&v=" + Date.now();
    if (!mostrarInact && tabla !== "historial") {
      url += "&solo_activos=1";
    }
    const opciones = { method: "GET" };
    const filtros = busqueda[tabla];
    if (Object.keys(filtros || {}).length) {
      opciones.method = "POST";
      opciones.headers = { "Content-Type": "application/json" };
      opciones.body = JSON.stringify(filtros);
    }
    const r = await fetch(url, opciones);
    const data = await r.json();
    if (data.status !== "ok") {
      registrarHistorial("error", tabla, data.message || "No se pudo exportar los datos");
      mostrarMensaje(data.message || "No se pudo exportar los datos", "red");
      return;
    }
    const filas = data.data || [];
    const cabeceras = columnas[tabla].map((c) => ({ campo: c, etiqueta: PRINT_LABELS[tabla][c] || c }));
    const conFiltros = Object.keys(filtros || {}).length > 0;
    descargarXLS(tabla, cabeceras, filas, conFiltros);
    registrarHistorial("exportar", tabla, "Datos de " + tabla + " exportados a Excel (" + filas.length + " registros)");
    mostrarMensaje("Se exportaron " + filas.length + " registros a Excel", "green");
  } catch (err) {
    registrarHistorial("error", tabla, "Error de conexión al exportar los datos");
    mostrarMensaje("Error de conexión al exportar los datos", "red");
  }
}

function exportarFichaPDF(tabla) {
  const form = document.getElementById("form" + cap(tabla));
  const id = form.elements[idHidden[tabla]].value;
  if (!id) {
    registrarHistorial("error", tabla, "Guarda primero el registro para poder exportar su ficha");
    mostrarMensaje("Guarda primero el registro para poder exportar su ficha", "#b7a000");
    return;
  }
  const fila = (cache[tabla] || []).find((x) => String(x[idHidden[tabla]]) === String(id));
  if (!fila) {
    registrarHistorial("error", tabla, "No se encontró el registro en la lista actual");
    mostrarMensaje("No se encontró el registro en la lista actual", "red");
    return;
  }
  const defs = {
    cliente: [["Nombre", fila.nombre], ["Documento", fila.documento], ["Celular", fila.celular], ["Dirección", fila["dirección"]], ["Estado", fila.estado === "1" ? "Activo" : "Inactivo"], ["Creado", fila.creado_en]],
    cobrador: [["Nombre", fila.nombre], ["Estado", fila.estado === "1" ? "Activo" : "Inactivo"], ["Creado", fila.creado_en]],
    zona: [["Descripción", fila.descripcion], ["Estado", fila.estado === "1" ? "Activo" : "Inactivo"], ["Creado", fila.creado_en], ["ID Cliente", fila.id_cliente], ["ID Cobrador", fila.id_cobrador]]
  }[tabla] || [];
  const pares = defs.map(([k, v]) =>
    '<span class="print-ficha-key">' + k + '</span><span>' + escapar(v === null || v === undefined ? "" : String(v)) + '</span>'
  ).join("");
  const fotoHtml = fila.tiene_foto === "1"
    ? '<div class="print-ficha-foto"><img src="' + apiUrl + "?tabla=" + tabla + "&foto=" + id + '" alt="Foto del registro"></div>'
    : '<div class="print-ficha-foto"><span>Sin foto</span></div>';
  const html = encabezadoImpresion() +
    '<h2 class="print-titulo">Ficha de ' + (PRINT_NOMBRES[tabla] || tabla) + ' N° ' + id + '</h2>' +
    '<div class="print-ficha"><div class="print-ficha-grid">' + pares + '</div>' + fotoHtml + '</div>' +
    '<p class="print-totalArchivos">Archivos vinculados: ' + (fila.n_archivos || "0") + '</p>';
  ultimaTablaExportada = tabla;
  registrarHistorial("exportar", tabla, "Ficha PDF de " + (PRINT_NOMBRES[tabla] || tabla) + " N° " + id + " generada");
  abrirPreviewPDF(html);
}

document.querySelectorAll(".btn-exportar-pdf").forEach((btn) => {
  btn.addEventListener("click", () => exportarPDFListado(btn.dataset.tabla));
});
document.querySelectorAll(".btn-exportar-csv").forEach((btn) => {
  btn.addEventListener("click", () => exportarDatosCSV(btn.dataset.tabla));
});
document.querySelectorAll(".btn-exportar-excel").forEach((btn) => {
  btn.addEventListener("click", () => exportarDatosExcel(btn.dataset.tabla));
});
document.querySelectorAll(".btn-ficha-pdf").forEach((btn) => {
  btn.addEventListener("click", () => exportarFichaPDF(btn.dataset.tabla));
});
document.querySelector(".btn-imprimir").addEventListener("click", () => {
  if (ultimaTablaExportada) {
    registrarHistorial("exportar", ultimaTablaExportada, "PDF de " + (PRINT_NOMBRES[ultimaTablaExportada] || ultimaTablaExportada) + " impreso/guardado");
  }
  window.print();
});
document.querySelector(".btn-cerrar-impresion").addEventListener("click", cerrarPreviewPDF);
window.onafterprint = cerrarPreviewPDF;
</script>
</body>
</html>
