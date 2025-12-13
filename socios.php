<?php
require_once "includes/conexion.php";

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Cargar todas las carreras para el selector
$carreras = [];
$result = $conn->query("SELECT id_carrera, nombre FROM carrera ORDER BY nombre ASC");
while ($row = $result->fetch_assoc()) {
    $carreras[] = $row;
}

// Definir acción (vista actual)
$accion = isset($_GET['accion']) ? $_GET['accion'] : '';
?>
<style>
/* ---- Contenedor principal de socios ---- */
.socios-container {
    padding: 20px;
    text-align: center;
}

.socios-container h2 {
    margin-bottom: 30px;
    font-size: 26px;
    color: #333;
}

/* ---- Botones grandes ---- */
.socios-botones {
    display: flex;
    justify-content: center;
    gap: 25px;
    margin-bottom: 30px;
}

.socio-btn {
    width: 280px;
    min-height: 160px;
    background: linear-gradient(135deg, #ffd4c2, #ffe8d9);
    border-radius: 14px;
    padding: 20px 18px;
    text-decoration: none;
    color: #444;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    position: relative;
    overflow: hidden;
    transition: transform 0.15s ease, box-shadow 0.15s ease;
    border: 1px solid rgba(0,0,0,0.04);
    cursor: pointer;
}

.socio-btn::after {
    content: "";
    position: absolute;
    top: -40px;
    right: -40px;
    width: 80px;
    height: 80px;
    background: rgba(255,255,255,0.4);
    border-radius: 50%;
}

.socio-btn:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 16px rgba(0,0,0,0.2);
    background: linear-gradient(135deg, #ffc0aa, #ffe0cf);
}

.socio-btn-icon {
    width: 50px;
    height: 50px;
    border-radius: 12px;
    background-color: rgba(255,255,255,0.7);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 26px;
    margin-bottom: 12px;
    color: #ff7b54;
    position: relative;
    z-index: 1;
}

.socio-btn-title {
    font-size: 18px;
    font-weight: 600;
    margin-bottom: 6px;
    position: relative;
    z-index: 1;
}

.socio-btn-desc {
    font-size: 13px;
    opacity: 0.9;
    position: relative;
    z-index: 1;
}

/* ---- Formulario de alta ---- */
.formulario-socio {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 12px;
    max-width: 700px;
    margin: 0 auto 25px;
    text-align: left;
}
.formulario-socio label {
    font-weight: bold;
    margin-top: 6px;
}
.formulario-socio input, .formulario-socio select {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 6px;
}
.btn-verificar, .btn-guardar {
    grid-column: span 2;
    padding: 10px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
}
.btn-verificar {
    background-color: #007bff;
    color: white;
}
.btn-guardar {
    background-color: #28a745;
    color: white;
}
.mensaje {
    grid-column: span 2;
    font-size: 14px;
}

/* ---- Tabla de socios ---- */
.tabla-socios {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    border-radius: 8px;
    overflow: hidden;
}
.tabla-socios th, .tabla-socios td {
    padding: 10px;
    border: 1px solid #ddd;
    text-align: left;
}
.tabla-socios th {
    background-color: #f8f9fa;
    color: #333;
}
.tabla-socios tr:nth-child(even) {
    background-color: #f2f2f2;
}
.acciones {
    display: flex;
    gap: 8px;
}
.btn-editar {
    background-color: #ffc107;
    color: #333;
    padding: 5px 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.btn-eliminar {
    background-color: #dc3545;
    color: white;
    padding: 5px 10px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
}
.btn-editar:hover, .btn-eliminar:hover {
    opacity: 0.8;
}

/* ---- Buscador de socios ---- */
.buscador-socios {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 10px;
    margin: 10px 0 15px;
}

.buscador-socios input {
    width: 320px;
    max-width: 80%;
    padding: 8px 10px;
    border-radius: 6px;
    border: 1px solid #ccc;
    font-size: 14px;
}

/* Colores combinando con el panel (naranja/coral) */
.buscador-socios button {
    padding: 8px 18px;
    border-radius: 20px;
    border: none;
    background-color: #f39c12; /* similar al botón Inicio */
    color: #fff;
    font-weight: 600;
    cursor: pointer;
    letter-spacing: 0.3px;
}

.buscador-socios button:hover {
    background-color: #e67e22;
}

/* Encabezado centrado del listado */
.titulo-listado-socios {
    text-align: center;
    margin-top: 5px;
    margin-bottom: 10px;
}

/* Responsive */
@media (max-width: 768px) {
    .socios-botones {
        flex-direction: column;
        align-items: center;
    }
    .socio-btn {
        width: 90%;
    }
}
</style>

<div class="socios-container">
    <h2>Gestión de Socios</h2>

    <?php if ($accion === ''): ?>
        <!-- ===== VISTA INICIAL: DOS BOTONES GRANDES ===== -->
        <div class="socios-botones">
            <a href="dashboard.php?page=socios&accion=alta" class="socio-btn">
                <div class="socio-btn-icon">
                    <i class="fas fa-user-plus"></i>
                </div>
                <span class="socio-btn-title">Agregar Socio</span>
                <span class="socio-btn-desc">Registrar un nuevo socio en el sistema.</span>
            </a>

            <a href="dashboard.php?page=socios&accion=listar" class="socio-btn">
                <div class="socio-btn-icon">
                    <i class="fas fa-users"></i>
                </div>
                <span class="socio-btn-title">Ver Socios</span>
                <span class="socio-btn-desc">Consultar todos los socios registrados.</span>
            </a>
        </div>

    <?php elseif ($accion === 'alta'): ?>
        <!-- ===== FORMULARIO DE ALTA DENTRO DE LA VISTA DE "AGREGAR SOCIO" ===== -->
        <a href="dashboard.php?page=socios" style="display:inline-block; margin-bottom:15px; color:#007bff; text-decoration:none;">
            <i class="fas fa-arrow-left"></i> Volver
        </a>

        <form id="formSocios" method="POST" action="procesar_socio.php" class="formulario-socio">
            <label for="dni">DNI:</label>
            <input type="text" id="dni" name="dni" required>
            <button type="button" id="btnVerificar" class="btn-verificar">Verificar</button>
            <div id="mensaje-verificacion" class="mensaje"></div>

            <label for="nombre">Nombre:</label>
            <input type="text" id="nombre" name="nombre" disabled required>

            <label for="apellido">Apellido:</label>
            <input type="text" id="apellido" name="apellido" disabled required>

            <label for="tipo">Tipo de socio:</label>
            <select name="tipo" id="tipo" disabled required>
                <option value="">-- Seleccione --</option>
                <option value="Alumno">Alumno</option>
                <option value="Docente">Docente</option>
            </select>

            <label for="id_carrera">Carrera (opcional):</label>
            <select name="id_carrera" id="id_carrera" disabled>
                <option value="">-- Sin carrera --</option>
                <?php foreach ($carreras as $c): ?>
                    <option value="<?= $c['id_carrera'] ?>"><?= htmlspecialchars($c['nombre']) ?></option>
                <?php endforeach; ?>
            </select>

            <button type="submit" id="btnGuardar" class="btn-guardar" disabled>Guardar</button>
        </form>

    <?php elseif ($accion === 'listar'): ?>
        <!-- ===== LISTADO DENTRO DE LA VISTA "VER SOCIOS" ===== -->
        <a href="dashboard.php?page=socios" style="display:inline-block; margin-bottom:15px; color:#007bff; text-decoration:none;">
            <i class="fas fa-arrow-left"></i> Volver
        </a>

        <!-- Buscador centrado -->
        <div class="buscador-socios">
            <input type="text" id="busquedaSocio" placeholder="Buscar por DNI, nombre, apellido o carrera...">
            <button type="button" id="btnBuscarSocio">Buscar</button>
        </div>

        <!-- Encabezado centrado -->
        <h3 class="titulo-listado-socios">Listado de Socios</h3>

        <div id="tablaSocios"></div>
    <?php endif; ?>
</div>

<script>
const accionActual = "<?= $accion ?>";

document.addEventListener('DOMContentLoaded', function () {
    // Solo cargar socios si estamos en la vista de listar
    if (accionActual === 'listar') {
        cargarSocios();

        // Eventos del buscador
        const inputBusqueda = document.getElementById('busquedaSocio');
        const btnBuscar = document.getElementById('btnBuscarSocio');

        if (btnBuscar && inputBusqueda) {
            btnBuscar.addEventListener('click', function () {
                cargarSocios(inputBusqueda.value.trim());
            });

            // Buscar al presionar Enter
            inputBusqueda.addEventListener('keyup', function (e) {
                if (e.key === 'Enter') {
                    cargarSocios(inputBusqueda.value.trim());
                }
            });
        }
    }

    // Asignar evento al botón Verificar solo si existe (vista alta)
    var btnVerificar = document.getElementById('btnVerificar');
    if (btnVerificar) {
        btnVerificar.addEventListener('click', function () {
            let dni = document.getElementById('dni').value;
            let mensajeDiv = document.getElementById('mensaje-verificacion');

            if (dni.trim() === "") {
                mensajeDiv.innerHTML = "<p style='color:red;'>Ingrese un DNI válido.</p>";
                return;
            }

            let xhr = new XMLHttpRequest();
            xhr.open("POST", "verificar_socio.php", true);
            xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
            xhr.onreadystatechange = function () {
                if (xhr.readyState === 4 && xhr.status === 200) {
                    let respuesta = JSON.parse(xhr.responseText);

                    if (respuesta.existe) {
                        mensajeDiv.innerHTML = "<p style='color:red;'>El socio ya existe ✅.</p>";
                        deshabilitarCampos();
                    } else {
                        mensajeDiv.innerHTML = "<p style='color:green;'>El socio no existe ❌. Complete los datos para registrarlo.</p>";
                        habilitarCampos();
                    }
                }
            };
            xhr.send("dni=" + encodeURIComponent(dni));
        });
    }
});

function habilitarCampos() {
    document.getElementById('nombre').disabled = false;
    document.getElementById('apellido').disabled = false;
    document.getElementById('tipo').disabled = false;
    document.getElementById('id_carrera').disabled = false;
    document.getElementById('btnGuardar').disabled = false;
}

function deshabilitarCampos() {
    document.getElementById('nombre').disabled = true;
    document.getElementById('apellido').disabled = true;
    document.getElementById('tipo').disabled = true;
    document.getElementById('id_carrera').disabled = true;
    document.getElementById('btnGuardar').disabled = true;
}

function cargarSocios(filtro = "") {
    const url = 'fetch_socio.php' + (filtro ? ('?q=' + encodeURIComponent(filtro)) : '');
    fetch(url)
        .then(response => response.text())
        .then(data => {
            const contenedor = document.getElementById('tablaSocios');
            if (contenedor) contenedor.innerHTML = data;
        });
}

function eliminarSocio(dni) {
    if (!confirm("¿Está seguro de eliminar este socio?")) return;

    fetch('eliminar_socio.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded'
        },
        body: 'dni=' + encodeURIComponent(dni)
    })
    .then(response => response.json())
    .then(data => {
        alert(data.mensaje);
        if (data.ok && accionActual === 'listar') {
            cargarSocios();
        }
    })
    .catch(error => {
        alert("Error de red al intentar eliminar.");
        console.error(error);
    });
}
</script>