<?php
ob_start();
include dirname(__FILE__) . '/menu/view.php';
$menu = ob_get_clean();

include dirname(__FILE__) . '/usuarios/view.php';

$data = $_POST;
if (is_array($data) && count($data) > 0) {
    $action = $data['action'];
    $titulo_general = $data['titulo_general'];
    if ($action == "consultar-contenido") {
        $array_armado = array(
            "atr_contenido" => $_POST['atr_contenido'],
            "titulo_general" => $_POST['titulo_general'],
        );
        $data = json_encode($array_armado);
        $data = $array_armado;

        $contenido = getContenido($data);
    }
    echo $contenido;
    exit;
} else {
    $titulo_general = 'Seleccione una opcion en el menu.';
}



function getContenido($data)
{
    $code = "200";
    $contenido = $data['atr_contenido'];
    $html = "";
    $titulo_general = "";

    if ($contenido == 'registrarUsuario') {
        $titulo_general = $data['titulo_general'];
        $html = viewUsuarios::form_ingreso();
    }

    if ($contenido == 'listar_usuarios') {
        $titulo_general = $data['titulo_general'];
        $html = viewUsuarios::Usuarios();
    }

    if ($contenido == 'iniciar_reconocimiento') {
        $titulo_general = $data['titulo_general'];
        $html = viewUsuarios::iniciar_reconocimiento();
    }

    $retorno = json_encode(
        array(
            "code" => $code,
            "titulo" => $titulo_general,
            "html" => rawurlencode(utf8_encode($html)),
        )
    );

    if ($html == "") {
        $retorno = json_encode(
            array(
                "code" => "404"
            )
        );
    }

    return $retorno;
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>Proyecto Reconocimiento</title>

    <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">

    <link href="../css/sb-admin-2.min.css" rel="stylesheet">
    <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/alertify.rtl.min.css" />
    <!-- Default theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/default.rtl.min.css" />
    <!-- Semantic UI theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/semantic.rtl.min.css" />
    <!-- Bootstrap theme -->
    <link rel="stylesheet" href="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/css/themes/bootstrap.rtl.min.css" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
</head>

<body id="page-top">

    <div id="wrapper">
        <?php echo $menu; ?>

        <div id="content-wrapper" class="d-flex flex-column">

            <h1 class="h3 mb-3 text-gray-800 mt-4 ml-4" id="card-title">
                <?php echo $titulo_general; ?>
            </h1>

            <div id="content">
                <div class="container-fluid">
                </div>
            </div>

            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>Copyright &copy; Your Website 2020</span>
                    </div>
                </div>
            </footer>
        </div>
    </div>


    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Select "Logout" below if you are ready to end your current session.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
                    <a class="btn btn-primary" href="login.html">Logout</a>
                </div>
            </div>
        </div>
    </div>

    <script src="../vendor/jquery/jquery.min.js"></script>
    <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>
    <script src="../js/sb-admin-2.min.js"></script>
    <script src="../vendor/datatables/jquery.dataTables.min.js"></script>
    <script src="../vendor/datatables/dataTables.bootstrap4.min.js"></script>
    <script src="../js/demo/datatables-demo.js"></script>
    <script src="../public/main.js"></script>
    <script src="//cdn.jsdelivr.net/npm/alertifyjs@1.14.0/build/alertify.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/face-api.js/dist/face-api.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
    document.getElementById("telefono").addEventListener("input", function () {
        if (this.value.length > 10) {
            this.value = this.value.slice(0, 10); // Recorta a 10 dígitos
        }
    });
    </script>

</body>

</html>