$(document).ready(iniciarEventos);

var internal_url_private = "../private/index.php";
var internal_url = "../private/contenido.php";
let modelsLoaded = false;
let loadedUsers = new Set();
let descriptorsCache = {};
let labeledFaceDescriptors = [];
let cameraActive = false;
let recognitionInterval = null;
let video = null;

async function iniciarEventos() {
  consultarContenido();
  registrarUsuario();
  FitrarContactos();
  eventoReconocimiento();
  validarTelefono();
  return 1;
}

function consultarContenido() {
  $("body").on("click", ".traer-contenido", function () {
    console.log("consultar contenido");
    var elemento = $(this);
    var atr_contenido = elemento.attr("contenido");
    var titulo_general = elemento.attr("titulo_general");
    var contenedor = $(".container-fluid");
    var contenedor_titulo = $("#card-title");
    var id_select = elemento.attr("id");

    if (!(typeof id_select !== "undefined" && id_select !== false)) {
      id_select = "";
    }

    if (!(typeof titulo_general !== "undefined" && titulo_general !== false)) {
      titulo_general = "SIN TITULO";
    }

    $.ajax({
      method: "POST",
      url: internal_url_private,
      data: {
        action: "consultar-contenido",
        atr_contenido: atr_contenido,
        titulo_general: titulo_general,
        id_select: id_select,
      },
      dataType: "json",
      beforeSend: function () {},
      success: async function (data) {
        var code = data.code;
        var titulo = data.titulo;
        var html = decodeURIComponent(data.html);
        if (code === "200") {
          contenedor.html(html);
          contenedor_titulo.html(titulo);
          if (cameraActive) {
              cameraActive = false;
              clearInterval(recognitionInterval);
              recognitionInterval = null;

              if (video && video.srcObject) {
                  video.srcObject.getTracks().forEach(track => track.stop());
              }
              video = null;
              console.log("Cámara apagada y reconocimiento detenido");
          }
        } else {
          contenedor.html(`
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> No se pudo traer el contenido.
            </div>
        `);
          contenedor_titulo.html(`
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Error:</strong> No se pudo traer el titulo.
            </div>
        `);
        }
        return 2;
      },
    });
  });
}

function alertas(title, text, icon) {
  Swal.fire({
  title: title,
  text: text,
  icon: icon
});
}

function registrarUsuario() {
  $("body").on("click", ".ingresarUsuario", function () {
    let nombre = document.getElementById("nombre").value;
    let identidad = document.getElementById("identidad").value;
    let telefono = document.getElementById("telefono").value;
    let cargo = document.getElementById("cargo").value;
    let codigo_empresa = document.getElementById("codigo_empresa").value;
    let imagenFile = document.getElementById("imagen").files[0];

    // Validaciones rápidas en el cliente
    if (
      !nombre ||
      !identidad ||
      !telefono ||
      !cargo ||
      !codigo_empresa ||
      !imagenFile
    ) {
      alertify.set("notifier", "position", "top-center");
      alertify.error("Todos los campos son obligatorios", 5);
      return;
    }

    let formData = new FormData();
    formData.append("action", "ingresarUsuario");
    formData.append("nombre", nombre);
    formData.append("identidad", identidad);
    formData.append("telefono", telefono);
    formData.append("cargo", cargo);
    formData.append("codigo_empresa", codigo_empresa);
    formData.append("imagen", imagenFile);

    $.ajax({
      method: "POST",
      url: internal_url,
      data: formData,
      dataType: "json",
      processData: false,
      contentType: false,
      success: async function (data) {
        var code = data.code;
        var mensaje = data.message;
        if (code == "200") {
          alertas("Exito", mensaje, "success");
          $('.traer-contenido[contenido="registrarUsuario"]').trigger("click");
        } else {
          alertas("Error", mensaje, "error");
        }
        return 2;
      },
    });
  });

  $("body").on("click", ".upload-button", function () {
    $(".file-upload").trigger("click");
  });

  $("body").on("change", ".file-upload", function (event) {
    const file = event.target.files[0];
    if (file) {
      const reader = new FileReader();
      reader.onload = (e) => {
        $(".profile-pic").attr("src", e.target.result);
      };
      reader.readAsDataURL(file);
    }
  });
}
function validarTelefono() {
$("body").on("input", "#telefono", function () {
    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10); // Recorta a 10 dígitos
    }
});
}

function eliminarUsuario(usuario_id) {
    let formData = new FormData();
    formData.append("action", "eliminarUsuario");
    formData.append("usuario_id", usuario_id);

    $.ajax({
      method: "POST",
      url: internal_url,
      data: formData,
      dataType: "json",
      processData: false,
      contentType: false,
      beforeSend: function () {
        $(".btn-close").trigger("click");
      },
      success: async function (data) {
        var code = data.code;
        var mensaje = data.message;
        if (code == "200") {
          alertas("Exito", mensaje, "success");
          $('.traer-contenido[contenido="listar_usuarios"]').trigger("click");
        } else {
          alertas("Error", mensaje, "error");
        }
        return 2;
      },
    });
}

function FitrarContactos() {
  $("body").on("click", "#completar_filtro", function () {
    let contacto_nombre = document.getElementById("contacto_nombre").value;
    let contacto_telefono = document.getElementById("contacto_telefono").value;
    var contenedor = $(".card-body");

    let formData = new FormData();
    formData.append("action", "filtrarContactos");
    formData.append("contacto_nombre", contacto_nombre);
    formData.append("contacto_telefono", contacto_telefono);

    $.ajax({
      method: "POST",
      url: internal_url,
      data: formData,
      dataType: "json",
      processData: false,
      contentType: false,
      beforeSend: function () {
        $(".btn-close").trigger("click");
      },
      success: async function (data) {
        console.log(data);
        var code = data.code;
        var mensaje = data.message;
        var html = decodeURIComponent(data.html);
        if (code === "200") {
          alertify.set("notifier", "position", "top-center");
          alertify.success(mensaje, 10);
          contenedor.html(html);
        } else {
          alertify.set("notifier", "position", "top-center");
          alertify.error(mensaje, 10);
        }
        return 2;
      },
    });
  });
}

function editarUsario(usuario_id) {
  
    let usuario_nombre = document.getElementById("nombre_"+usuario_id).value;
    let usuario_telefono = document.getElementById("telefono_"+usuario_id).value;
    let cargo_usuario = document.getElementById("cargo_"+usuario_id).value;

    let formData = new FormData();
    formData.append("action", "editarUsuario");
    formData.append("usuario_id", usuario_id);
    formData.append("nombre", usuario_nombre);
    formData.append("telefono", usuario_telefono);
    formData.append("cargo", cargo_usuario);

    $.ajax({
      method: "POST",
      url: internal_url,
      data: formData,
      dataType: "json",
      processData: false,
      contentType: false,
      beforeSend: function () {
        $(".btn-close").trigger("click");
      },
      success: async function (data) {
        console.log(data);
        var code = data.code;
        var mensaje = data.message;
        var html = decodeURIComponent(data.html);
        if (code == "200") {
          alertas("Exito", mensaje, "success");
          $('.traer-contenido[contenido="listar_usuarios"]').trigger("click");
        } else {
          alertas("Error", mensaje, "error");
        }
        return 2;
      },
    });
}

function eventoReconocimiento() {
  $("body").on("click", "#selectEmpresa", async function () {
    let empresa_id = document.getElementById("empresaSelect").value;
    var contenedor = $("#main-content");
    if (!empresa_id) {
      alertify.set("notifier", "position", "top-center");
      alertify.warning("Debe seleccionar una empresa", 10);
      return;
    }

    await loadModels();
    await loadLabeledImagesAsync();

    console.log("Descriptores cargados:", labeledFaceDescriptors);

    contenedor.css("display", "block");
    contenedor.attr("empresa_id", empresa_id);
    
    hideEmpresaForm();
  });
}

async function loadModels() {
  const MODEL_URL = "../public/models/";
  console.log(MODEL_URL);
  await faceapi.nets.ssdMobilenetv1.loadFromUri(MODEL_URL);
  await faceapi.nets.faceLandmark68Net.loadFromUri(MODEL_URL);
  await faceapi.nets.faceRecognitionNet.loadFromUri(MODEL_URL);
  modelsLoaded = true;
  console.log("Modelos cargados");
}

async function loadLabeledImagesAsync() {
  const empresa_id = document.getElementById("empresaSelect").value;
  console.log(empresa_id);
  if (!empresa_id) {
    console.error("No se ha seleccionado una empresa");
    return [];
  }

  let formData = new FormData();
  formData.append("action", "traer_usuarios_por_empresa");
  formData.append("empresa_id", empresa_id);

  $.ajax({
    method: "POST",
    url: internal_url,
    data: formData,
    dataType: "json",
    processData: false,
    contentType: false,
    beforeSend: function () {},
    success: async function (data) {
      console.log(data);
      let { labels, totalUsers } = data;

      if (!Array.isArray(labels)) {
        alertify.set("notifier", "position", "top-center");
        alertify.warning("Formato de respuesta inválido", 10);
        return;
      }

      labeledFaceDescriptors = [];

      const batchSize = 10;
      for (let i = 0; i < labels.length; i += batchSize) {
        let batch = labels.slice(i, i + batchSize);
        await processBatch(batch, empresa_id);
      }

      console.log("Descriptores cargados:", labeledFaceDescriptors);
    },
    error: function (xhr, status, error) {
      console.error("Error en la petición:", error);
    },
    complete: function () {},
  });
}

// Función para mostrar mensajes al usuario
function notifyUser(mensaje, esError = false) {
    alertify.set("notifier", "position", "top-center");
    if (esError) {
        alertify.error(mensaje, 5);
    } else {
        alertify.success(mensaje, 5);
    }
}

// Variables de control
let parpadeoDetectado = false;
let movimientoDetectado = false;
let validacionActiva = false;
let posicionInicial = null;

// Variables para detectar parpadeo real
let ojosCerradosFrames = 0;
let ojosAbiertosFrames = 0;
const FRAMES_CERRADOS_MIN = 2; 
const FRAMES_ABIERTOS_MIN = 2;

// Funciones auxiliares
function calcularEAR(ojo) {
    const distanciaVertical1 = distancia(ojo[1], ojo[5]);
    const distanciaVertical2 = distancia(ojo[2], ojo[4]);
    const distanciaHorizontal = distancia(ojo[0], ojo[3]);
    return (distanciaVertical1 + distanciaVertical2) / (2.0 * distanciaHorizontal);
}

function distancia(p1, p2) {
    return Math.sqrt(Math.pow((p1.x - p2.x), 2) + Math.pow((p1.y - p2.y), 2));
}

function detectarParpadeo(landmarks) {
    const leftEye = landmarks.getLeftEye();
    const rightEye = landmarks.getRightEye();

    const EARizq = calcularEAR(leftEye);
    const EARder = calcularEAR(rightEye);

    const umbral = 0.28; // más alto para mejor sensibilidad
    const ojosCerrados = EARizq < umbral && EARder < umbral;

    if (ojosCerrados) {
        ojosCerradosFrames++;
        ojosAbiertosFrames = 0;
    } else {
        if (ojosCerradosFrames >= FRAMES_CERRADOS_MIN) {
            ojosAbiertosFrames++;
            if (ojosAbiertosFrames >= FRAMES_ABIERTOS_MIN) {
                ojosCerradosFrames = 0;
                ojosAbiertosFrames = 0;
                return true; // parpadeo detectado
            }
        } else {
            ojosCerradosFrames = 0;
        }
    }
    return false;
}

function detectarMovimiento(landmarks) {
    const nariz = landmarks.getNose()[0];
    if (!posicionInicial) {
        posicionInicial = nariz;
        return false;
    }
    const desplazamiento = distancia(posicionInicial, nariz);
    return desplazamiento > 8;
}

// Evento de inicio de cámara con validación
$("body").on("click", "#start-camera", async function () {
    console.log("Botón de activar cámara presionado");

    let empresaId = $("#main-content").attr("empresa_id"); 
    if (!empresaId) {
        console.error("Seleccione una empresa primero");
        return;
    }

    video = document.getElementById('video');
    cameraActive = true; // Marcar que la cámara está encendida
    startCamera();

    video.addEventListener('loadeddata', async () => {
        const canvas = faceapi.createCanvasFromMedia(video);
        canvas.style.position = 'absolute';
        canvas.style.top = '0';
        canvas.style.left = '0';
        canvas.style.width = '100%';
        canvas.style.height = '100%';
        document.getElementById('camera').appendChild(canvas);

        const updateCanvasSize = () => {
            const displaySize = { width: video.clientWidth, height: video.clientHeight };
            faceapi.matchDimensions(canvas, displaySize);
        };

        updateCanvasSize();
        window.addEventListener('resize', updateCanvasSize);

        recognitionInterval = setInterval(async () => {
            if (!cameraActive) return; // Si la cámara está apagada, no hace nada

            const detectionParaValidacion = await faceapi.detectSingleFace(video).withFaceLandmarks();

            if (detectionParaValidacion) {
                const landmarks = detectionParaValidacion.landmarks;

                if (!parpadeoDetectado && detectarParpadeo(landmarks)) {
                    parpadeoDetectado = true;
                    notifyUser('Parpadeo detectado, ahora mueve la cabeza', false);
                }

                if (parpadeoDetectado && !movimientoDetectado && detectarMovimiento(landmarks)) {
                    movimientoDetectado = true;
                    notifyUser('Movimiento detectado, iniciando reconocimiento...', false);
                }
            }

            if (parpadeoDetectado && movimientoDetectado && !validacionActiva && labeledFaceDescriptors.length > 0) {
                validacionActiva = true;

                const detectionsRecon = await faceapi.detectAllFaces(video)
                    .withFaceLandmarks()
                    .withFaceDescriptors();

                const displaySize = { width: video.clientWidth, height: video.clientHeight };
                const resizedDetections = faceapi.resizeResults(detectionsRecon, displaySize);

                const canvas = document.querySelector('#camera canvas');
                canvas.getContext('2d').clearRect(0, 0, canvas.width, canvas.height);
                faceapi.draw.drawDetections(canvas, resizedDetections);
                faceapi.draw.drawFaceLandmarks(canvas, resizedDetections);

                const faceMatcher = new faceapi.FaceMatcher(labeledFaceDescriptors, 0.5);
                const results = resizedDetections.map(d => faceMatcher.findBestMatch(d.descriptor));

                results.forEach((result, i) => {
                    const box = resizedDetections[i].detection.box;
                    const drawBox = new faceapi.draw.DrawBox(box, { 
                        label: result.toString(), 
                        boxColor: result.label === 'unknown' ? 'red' : 'green' 
                    });
                    drawBox.draw(canvas);

                    if (result.label === 'unknown') {
                        notifyUser('Usuario no encontrado', true);
                    } else {
                        notifyUser(`Bienvenido ${result.label}`, false);
                    }
                });

                setTimeout(() => { 
                    validacionActiva = false; 
                    parpadeoDetectado = false; 
                    movimientoDetectado = false; 
                    posicionInicial = null;
                }, 5000);
            }

            if (!parpadeoDetectado) {
                notifyUser('Por favor parpadea para continuar', true);
            } else if (parpadeoDetectado && !movimientoDetectado) {
                notifyUser('Mueve la cabeza para confirmar', true);
            }

        }, 100);
    });
});


let ultimoMensaje = '';
let tiempoUltimoMensaje = 0;

function notifyUser(mensaje, esError = false) {
    const ahora = Date.now();
    // Si es el mismo mensaje y han pasado menos de 2 segundos, no lo mostramos otra vez
    if (mensaje === ultimoMensaje && (ahora - tiempoUltimoMensaje) < 3000) {
        return;
    }
    ultimoMensaje = mensaje;
    tiempoUltimoMensaje = ahora;

    alertify.set("notifier", "position", "top-center");
    if (esError) {
        alertify.error(mensaje, 3);
    } else {
        alertify.success(mensaje, 3);
    }
}



async function startCamera() {
  if (!modelsLoaded) {
      console.error("Los modelos no se han cargado aún.");
      return;
  }

  const video = document.getElementById('video');

  if (navigator.mediaDevices.getUserMedia) {
      navigator.mediaDevices.getUserMedia({ video: {} })
          .then(function(stream) {
              video.srcObject = stream;
              video.play();
              console.log("Cámara activada");
          })
          .catch(function(error) {
              console.error("Error al activar la cámara: ", error);
          });
  } else {
      console.error("getUserMedia no es soportado en este navegador.");
  }

}

async function processBatch(batch, empresa_id) {
  if (!modelsLoaded) {
    await loadModels();
    modelsLoaded = true;
  }

  await Promise.all(
    batch.map(async (label) => {
      loadedUsers.add(label);

      let formData = new FormData();
      formData.append("action", "obtener_imagen_usuario");
      formData.append("nombre_usuario", label);
      formData.append("empresa_id", empresa_id);

      try {
        const nombreImagen = await new Promise((resolve, reject) => {
          $.ajax({
            url: internal_url,
            method: "POST",
            data: formData,
            processData: false,
            contentType: false,
            dataType: "json",
            success: function (data) {
              console.log()
              if (data && data.imagen) {
                resolve(data.imagen);
              } else {
                reject(`No se encontró imagen para ${label}`);
              }
            },
            error: function (xhr, status, error) {
              console.error(`Error AJAX para ${label}:`, error);
              reject(error);
            },
          });
        });

        const imgUrl = `/proyecto_reconocimiento_php/public/images_user/${nombreImagen}`;
        console.log(imgUrl);
        const img = await faceapi.fetchImage(imgUrl);

        if (!img) {
          console.error(`No se pudo cargar la imagen para ${label}`);
          return;
        }

        const detections = await faceapi
          .detectSingleFace(img)
          .withFaceLandmarks()
          .withFaceDescriptor();

        if (detections && detections.descriptor) {
          const labeledDescriptor = new faceapi.LabeledFaceDescriptors(label, [
            detections.descriptor,
          ]);

          if (!labeledFaceDescriptors.some((d) => d.label === label)) {
            labeledFaceDescriptors.push(labeledDescriptor);
            descriptorsCache[label] = labeledDescriptor;
          }
        } else {
          console.error(`No se detectó un rostro para el usuario: ${label}`);
        }
      } catch (error) {
        console.error(`Error procesando usuario ${label}:`, error);
      }
    })
  );
}

function hideEmpresaForm() {
  document.getElementById("empresa-selection").style.display = "none";
}
