var tabla;

// Función que se ejecuta al inicio
function init() {
    mostrarform(false);
    listar();

    // Manejo del formulario
    $("#formulario").on("submit", function (e) {
        guardaryeditar(e);
    });

    // Cargar categorías al select de categorías
    cargarCategorias();

    // Manejar cambios en la categoría
    $("#idcategoria").change(function () {
        manejarCambioCategoria();
    });

    // Desencadenar el evento de cambio en la categoría al cargar la página
    $("#idcategoria").trigger("change");

    // Ocultar la imagen
    $("#imagenmuestra").hide();
}

$(document).ready(function () {

    // Cargar categorías
    $.post("../ajax/articulo.php?op=selectCategoria", function (data) {
        // Limpia las opciones actuales y agrega la opción por defecto
        $("#idcategoria").html('<option value="">Seleccione una categoría</option>' + data).selectpicker('refresh');
        
    });

    // Cargar subcategorías según categoría seleccionada
    $("#idcategoria").change(function () {
      const idcategoria = $(this).val();
      if (idcategoria) {
        $.post("../ajax/articulo.php?op=selectSubCategoria", { idcategoria: idcategoria }, function (data) {
          $("#idsub_categorias").html(data).selectpicker('refresh');
        });
      } else {
        $("#idsub_categorias").html('<option value="">Seleccione una subcategoría</option>').selectpicker('refresh');
      }
    });

    // Mostrar campos dinámicos según categoría y subcategoría
    $("#idcategoria, #idsub_categorias").change(function () {
      const categoria = $("#idcategoria option:selected").text().toLowerCase();
      const subcategoria = $("#idsub_categorias option:selected").text().toLowerCase();
      let html = "";

      if (categoria === "libros") {
          html += ` 
          <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
            <label>Autores:</label>
            <select class="form-control" name="autores[]" id="autores" multiple>
              <!-- Aquí se cargarán los autores desde la base de datos -->
            </select>
            <small class="form-text text-muted">Podés seleccionar uno o varios autores.</small>
          </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Editorial:</label>
              <input type="text" class="form-control" name="editorial" id="editorial" placeholder="Editorial del libro">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Páginas:</label>
              <input type="number" class="form-control" name="paginas" id="paginas" placeholder="Páginas del libro">
            </div>`;
      } else if (categoria === "tecnología") {
          if (subcategoria === "celulares") {
              html += ` 
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <label>Marca:</label>
                  <input type="text" class="form-control" name="marca" id="marca" placeholder="Marca del celular">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <label>Modelo:</label>
                  <input type="text" class="form-control" name="modelo" id="modelo" placeholder="Modelo del celular">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <label>Sistema Operativo:</label>
                  <input type="text" class="form-control" name="sistema_operativo" id="sistema_operativo" placeholder="Sistema Operativo">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <label>RAM:</label>
                  <input type="number" class="form-control" name="ram" id="ram" placeholder="Memoria RAM">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                  <label>Almacenamiento:</label>
                  <input type="number" class="form-control" name="almacenamiento" id="almacenamiento" placeholder="Almacenamiento">
                </div>`;
          } else if (subcategoria === "parlantes") {
              html += ` 
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Marca:</label>
                    <input type="text" class="form-control" name="marca" id="marca" placeholder="Marca del parlante">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Potencia (W):</label>
                    <input type="text" class="form-control" name="potencia" id="potencia" placeholder="Potencia en watts">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Tipo de conexión:</label>
                    <select class="form-control" name="tipo_conexion" id="tipo_conexion">
                        <option value="">Seleccionar...</option>
                        <option value="Bluetooth">Bluetooth</option>
                        <option value="Cable">Cable</option>
                    </select>
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Batería:</label>
                    <input type="text" class="form-control" name="bateria" id="bateria" placeholder="Capacidad de la batería">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Impedancia (Ohm):</label>
                    <input type="text" class="form-control" name="impedancia" id="impedancia" placeholder="Impedancia en ohmios">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Horas de duración:</label>
                    <input type="text" class="form-control" name="horas_duracion" id="horas_duracion" placeholder="Horas de duración">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Tiempo de carga (horas):</label>
                    <input type="text" class="form-control" name="horas_carga" id="horas_carga" placeholder="Tiempo de carga en horas">
                </div>`;
          } else if (subcategoria === "camaras") {
            html += ` 
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Marca:</label>
                    <input type="text" class="form-control" name="marca" id="marca" placeholder="Marca de la cámara">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Resolución:</label>
                    <input type="text" class="form-control" name="resolucion" id="resolucion" placeholder="Ejemplo: 1080p, 4K">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Tipo:</label>
                    <select class="form-control" name="tipo" id="tipo">
                        <option value="">Seleccionar...</option>
                        <option value="IP">IP</option>
                        <option value="Análoga">Análoga</option>
                        <option value="Domo">Domo</option>
                        <option value="Bullet">Bullet</option>
                    </select>
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Visión Nocturna:</label>
                    <select class="form-control" name="vision_nocturna" id="vision_nocturna">
                        <option value="">Seleccionar...</option>
                        <option value="Sí">Sí</option>
                        <option value="No">No</option>
                    </select>
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Almacenamiento:</label>
                    <input type="text" class="form-control" name="almacenamiento" id="almacenamiento" placeholder="Ejemplo: Tarjeta SD 128GB, NVR">
                </div>
                <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <label>Conectividad:</label>
                    <select class="form-control" name="conectividad" id="conectividad">
                        <option value="">Seleccionar...</option>
                        <option value="WiFi">WiFi</option>
                        <option value="Cableado">Cableado</option>
                        <option value="Ambos">Ambos</option>
                    </select>
                </div>`;
        }
        
      }

      $("#campos_especificos").html(html);
      cargarAutores();
      
    });

  });
  document.addEventListener("DOMContentLoaded", () => {
  fetch("../Stock_Quipu/ajax/articulo.php?op=listar_recientes")
    .then(res => res.json())
    .then(data => {
      const carouselContent = document.getElementById("carousel-libros-content");
      carouselContent.innerHTML = "";

      const chunkSize = 3; // 3 libros por slide
      for (let i = 0; i < data.length; i += chunkSize) {
        const chunk = data.slice(i, i + chunkSize);
        const item = document.createElement("div");
        item.className = `carousel-item ${i === 0 ? "active" : ""}`;

        const cards = chunk.map(libro => `
          <div class="col-md-4 d-flex justify-content-center">
            <div class="card border-0 shadow-sm" style="width: 16rem;">
              <img src="../Stock_Quipu/files/articulos/${libro.imagen}" class="card-img-top" alt="${libro.nombre}" style="height: 250px; object-fit: cover;">
              <div class="card-body text-center">
                <h6 class="card-title fw-semibold">${libro.nombre}</h6>
                <p class="card-text text-muted mb-1">${libro.autor || ""}</p>
                <p class="fw-bold mb-0">$${libro.precio_venta || "Consultar"}</p>
              </div>
            </div>
          </div>
        `).join("");

        item.innerHTML = `<div class="row justify-content-center g-3">${cards}</div>`;
        carouselContent.appendChild(item);
      }
    })
    .catch(err => console.error("Error al cargar libros recientes:", err));
});

// Función limpiar
function limpiar() {
  $("#codigo").val("");
  $("#nombre").val("");
  $("#descripcion").val("");
  $("#stock").val("");
  $("#autor").val("");
  $("#editorial").val("");
  $("#paginas").val("");
  $("#marca").val("");
  $("#modelo").val("");
  $("#sistema_operativo").val("");
  $("#ram").val("");
  $("#almacenamiento").val("");
  $("#potencia").val("");
  $("#tipo_conexion").val("");
  $("#bateria").val("");
  $("#impedancia").val("");
  $("#horas_duracion").val("");
  $("#horas_carga").val("");
  $("#resolucion").val("");
  $("#tipo").val("");
  $("#vision_nocturna").val("");
  $("#almacenamiento_camara").val("");
  $("#conectividad").val("");
  $("#imagenmuestra").attr("src", "");
  $("#imagenactual").val("");
  $("#print").hide();
  $("#idarticulo").val("");
  $("#idsub_categorias").html('<option value="">Seleccione una subcategoria</option>');
  $('#idsub_categorias').selectpicker('refresh');
  $("#campos_especificos").html(""); // Limpiar campos específicos

}


// Función mostrar formulario
function mostrarform(flag) {
    limpiar();
    if (flag) {
        $("#listadoregistros").hide();
        $("#formularioregistros").show();
        $("#btnGuardar").prop("disabled", false);
        $("#btnagregar").hide();
    } else {
        $("#listadoregistros").show();
        $("#formularioregistros").hide();
        $("#btnagregar").show();
    }
}

// Función cancelarform
function cancelarform() {
    limpiar();
    mostrarform(false);
}

// Función Listar
function listar() {
    tabla = $('#tbllistado').dataTable({
        "aProcessing": true, // Activamos el procesamiento del datatables
        "aServerSide": true, // Paginación y filtrado realizados por el servidor
        dom: 'Bfrtip', // Definimos los elementos del control de tabla
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            'pdf'
        ],
        "ajax": {
            url: '../ajax/articulo.php?op=listar',
            type: "get",
            dataType: "json",
            error: function (e) {
                console.log(e.responseText);
            }
        },
        "bDestroy": true,
        "iDisplayLength": 5, // Paginación
        "order": [[0, "desc"]] // Ordenar (columna, orden)
    }).DataTable();
}

// Función para guardar o editar
function guardaryeditar(e) {
    e.preventDefault(); // No se activará la acción predeterminada del evento
    $("#btnGuardar").prop("disabled", true);
    var formData = new FormData($("#formulario")[0]);

    $.ajax({
      url: "../ajax/articulo.php?op=guardaryeditar",
      type: "POST",
      data: formData,
      contentType: false,
      processData: false,
      success: function (datos) {
        bootbox.alert(datos, function() {
          location.reload(); // Refresca la página al cerrar el mensaje
        });
        mostrarform(false);
        tabla.ajax.reload();
      }
    });
    limpiar();
}

function mostrar(idarticulo) {
  $.post("../ajax/articulo.php?op=mostrar", { idarticulo: idarticulo }, function (data, status) {
    console.log("Respuesta del servidor:", data);
    data = JSON.parse(data);

    if (data.error) {
      console.error("Error al obtener los datos:", data.error);
      return;
    }

    mostrarform(true);
    $("#idcategoria").val(data.idcategoria).selectpicker('refresh');

    // Cargar las subcategorías y luego los campos dinámicos
    $.post("../ajax/articulo.php?op=selectSubCategoria", { idcategoria: data.idcategoria }, function (subdata) {
      $("#idsub_categorias").html(subdata).selectpicker('refresh');
      $("#idsub_categorias").val(data.idsub_categorias).selectpicker('refresh');

      const categoria = data.idcategoria;
      const subcategoria = data.idsub_categorias;

      let html = "";

      if (categoria === "20") {
  html += ` 
    <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
      <label>Autores:</label>
      <select class="form-control" name="autores[]" id="autores" multiple>
        <!-- Aquí se cargarán los autores desde la base de datos -->
      </select>
      <small class="form-text text-muted">Podés seleccionar uno o varios autores.</small>
    </div>

    <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
      <label>Editorial:</label>
      <input type="text" class="form-control" name="editorial" id="editorial" placeholder="Editorial del libro" value="${data.editorial}">
    </div>

    <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
      <label>Páginas:</label>
      <input type="number" class="form-control" name="paginas" id="paginas" placeholder="Páginas del libro" value="${data.paginas}">
    </div>`;
}
 else if (categoria === "23") {
        if (subcategoria === "11") {
          html += ` 
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Marca:</label>
              <input type="text" class="form-control" name="marca" id="marca" placeholder="Marca del celular" value="${data.marca}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Modelo:</label>
              <input type="text" class="form-control" name="modelo" id="modelo" placeholder="Modelo del celular" value="${data.modelo}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Sistema Operativo:</label>
              <input type="text" class="form-control" name="sistema_operativo" id="sistema_operativo" placeholder="Sistema Operativo" value="${data.sistema_operativo}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>RAM:</label>
              <input type="number" class="form-control" name="ram" id="ram" placeholder="Memoria RAM" value="${data.ram}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Almacenamiento:</label>
              <input type="number" class="form-control" name="almacenamiento" id="almacenamiento" placeholder="Almacenamiento" value="${data.almacenamiento}">
            </div>`;
        } else if (subcategoria === "12") {
          html += ` 
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Marca:</label>
              <input type="text" class="form-control" name="marca" id="marca" placeholder="Marca del parlante" value="${data.marca}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Potencia (W):</label>
              <input type="text" class="form-control" name="potencia" id="potencia" placeholder="Potencia en watts" value="${data.potencia}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Tipo de conexión:</label>
              <select class="form-control" name="tipo_conexion" id="tipo_conexion">
                <option value="">Seleccionar...</option>
                <option value="Bluetooth" ${data.tipo_conexion === 'Bluetooth' ? 'selected' : ''}>Bluetooth</option>
                <option value="Cable" ${data.tipo_conexion === 'Cable' ? 'selected' : ''}>Cable</option>
              </select>
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Batería:</label>
              <input type="text" class="form-control" name="bateria" id="bateria" placeholder="Capacidad de la batería" value="${data.bateria}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Impedancia (Ohm):</label>
              <input type="text" class="form-control" name="impedancia" id="impedancia" placeholder="Impedancia en ohmios" value="${data.impedancia}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Horas de duración:</label>
              <input type="text" class="form-control" name="horas_duracion" id="horas_duracion" placeholder="Horas de duración" value="${data.horas_duracion}">
            </div>
            <div class="form-group col-lg-6 col-md-6 col-sm-6 col-xs-12">
              <label>Tiempo de carga (horas):</label>
              <input type="text" class="form-control" name="horas_carga" id="horas_carga" placeholder="Tiempo de carga en horas" value="${data.horas_carga}">
            </div>`;
        }
      }

      $("#campos_especificos").html(html);
      cargarAutores(data.idlibro);
    });

    // Resto de datos comunes del artículo
    $("#nombre").val(data.nombre);
    $("#descripcion").val(data.descripcion);
    $("#stock").val(data.stock);
    $("#imagenmuestra").attr("src", "../files/articulos/" + data.imagen).show();
    $("#imagenactual").val(data.imagen);
    $("#idarticulo").val(data.idarticulo);
  });
}
function cargarAutores(idlibro = null) {
  $.ajax({
    url: "../ajax/autores.php?op=listar_activos",
    type: "GET",
    dataType: "json",
    success: function (autores) {
      const autoresSelect = document.getElementById("autores");

      // Limpiar el select
      autoresSelect.innerHTML = "";

      // Crear las opciones
      autores.forEach(a => {
        const option = document.createElement("option");
        option.value = a.idautor;
        option.textContent = a.nombre;
        autoresSelect.appendChild(option);
      });

      // Destruir instancia anterior si ya existía
      if (autoresSelect.choicesInstance) {
        autoresSelect.choicesInstance.destroy();
      }

      // Inicializar Choices.js
      const choicesAutores = new Choices(autoresSelect, {
        removeItemButton: true,
        searchPlaceholderValue: 'Buscar autor...',
        noResultsText: 'No se encontraron autores',
        shouldSort: false
      });

      autoresSelect.choicesInstance = choicesAutores;

      // Si estamos editando un libro, marcar los autores asociados
      if (idlibro) {
        $.ajax({
          url: "../ajax/autores.php?op=autoresPorLibro",
          type: "POST",
          data: { idlibro: idlibro },
          dataType: "json",
          success: function (autoresLibro) {
            autoresLibro.forEach(a => {
              choicesAutores.setChoiceByValue(a.idautor.toString());
            });
          }
        });
      }
    }
  });
}

// Función para desactivar registros
function desactivar(idarticulo) {
    bootbox.confirm("¿Está Seguro de desactivar el artículo?", function (result) {
        if (result) {
            $.post("../ajax/articulo.php?op=desactivar", { idarticulo: idarticulo }, function (e) {
                bootbox.alert(e);
                tabla.ajax.reload();
            });
        }
    });
}

// Función para activar registros
function activar(idarticulo) {
    bootbox.confirm("¿Está Seguro de activar el Artículo?", function (result) {
        if (result) {
            $.post("../ajax/articulo.php?op=activar", { idarticulo: idarticulo }, function (e) {
                bootbox.alert(e);
                tabla.ajax.reload();
            });
        }
    });
}

// Función para generar el código de barras
function generarbarcode() {
  codigo = $("#codigo").val();
  JsBarcode("#barcode", codigo);
  $("#print").show();
}

// Función para imprimir el Código de barras
function imprimir() {
  $("#print").printArea();
}

init();
