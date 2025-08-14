<?php
include_once 'model.php';
date_default_timezone_set('America/Bogota');

class viewUsuarios
{

    public static function form_ingreso()
    {
        $list_empresas = Modelusuarios::consultar_empresas('')['data']['empresas'];
        $options_input = "";

        foreach ($list_empresas as $key => $value) {
            $id = $value['id'];
            $nombre = $value['nombre'];
            $options_input .= <<<HTML
                <option value="$id">$id - $nombre</option>
            HTML;
        }

        $html = <<<HTML
        <div class="mb-3 col-lg-6 col-12 p-4 mx-auto" style="border: 2px solid #3B62D1; border-radius: 10px;">
            <div class="col-lg-12 px-2">
                <h2><b style="font-size:17px;font-weight:bold; color:#3B62D1;">FORMULARIO DE REGISTRO</b></h2>
                <hr>
            </div>
            <form>
                <div class="row">
                    <div class="mb-3 col-lg-6 col-12">
                        <label for="nombre" class="form-label" style="font-weight:bold; color:#3B62D1;">Nombre:</label>
                        <input type="text" class="form-control" id="nombre" placeholder="Ingrese nombre usuario" style="border: 2px solid #3B62D1; color: #3B62D1;">
                    </div>
                    <div class="mb-3 col-lg-6 col-12">
                        <label for="identidad" class="form-label" style="font-weight:bold; color:#3B62D1;">Identificaci&oacute;n:</label>
                        <input type="number" class="form-control" id="identidad" placeholder="Ingrese identidad usuario" style="border: 2px solid #3B62D1; color: #3B62D1;">
                    </div>
                    <div class="mb-3 col-lg-6 col-12">
                        <label for="telefono" class="form-label" style="font-weight:bold; color:#3B62D1;">Tel&eacute;fono:</label>
                        <input type="number" min="0" max="10" class="form-control" id="telefono" placeholder="Ingrese telefono usuario" style="border: 2px solid #3B62D1; color: #3B62D1;">
                    </div>
                    <script>
                    document.getElementById("telefono").addEventListener("input", function () {
                        if (this.value.length > 10) {
                            this.value = this.value.slice(0, 10); // Recorta a 10 dígitos
                        }
                    });
                    </script>
                    <div class="mb-3 col-lg-6 col-12">
                        <label for="cargo" class="form-label" style="font-weight:bold; color:#3B62D1;">Cargo:</label>
                        <input type="text" class="form-control" id="cargo" placeholder="Ingrese cargo usuario" style="border: 2px solid #3B62D1; color: #3B62D1;">
                    </div>
                    <div class="mb-3 col-lg-6 col-12">
                        <label for="codigo_empresa" class="form-label" style="font-weight:bold; color:#3B62D1;">Empresa:</label>
                        <select id="codigo_empresa" class="form-select" style="border: 2px solid #3B62D1; color: #3B62D1; cursor: pointer;">
                            <option value="">Seleccione una empresa</option>
                            $options_input
                        </select>
                    </div>

                    <div class="col-12 text-center mb-3">
                        <div class="circle">
                            <img class="profile-pic" src="https://t3.ftcdn.net/jpg/03/46/83/96/360_F_346839683_6nAPzbhpSkIpb8pmAwufkC7c5eD7wYws.jpg">
                        </div>
                        <div class="p-image">
                            <i class="fa fa-camera upload-button"></i>
                            <input id="imagen" class="file-upload" type="file" accept="image/*"/>
                        </div>
                    </div>

                    <div class="mb-3 col-lg-12 col-12 d-flex justify-content-center">
                        <input type="button" class="ingresarUsuario col-lg-6 mt-4 btn mx-auto" style="background:#3B62D1; color:white; font-weight:bold;" value="INGRESAR USUARIO"/>
                  </div>
                </div>
            </form>
        </div>



        <style>
            .profile-pic {
                width: 200px;
                max-height: 200px;
                display: inline-block;
                object-fit: cover;
            }

            .file-upload {
                display: none;
            }

            .circle {
                border-radius: 100% !important;
                overflow: hidden;
                width: 128px;
                height: 128px;
                border: 2px solid rgba(255, 255, 255, 0.2);
                margin: 0 auto; /* Centrar horizontalmente */
            }

            img {
                max-width: 100%;
                height: auto;
            }

            .p-image {
                margin-top: 8px;
                text-align: center;
                color: #666666;
                cursor: pointer;
                transition: all .3s cubic-bezier(.175, .885, .32, 1.275);
            }

            .p-image:hover {
                color: #999;
            }

            .upload-button {
                font-size: 1.2em;
            }

        </style>
HTML;

        return $html;
    }

    public static function iniciar_reconocimiento()
    {

        $list_empresas = Modelusuarios::consultar_empresas('')['data']['empresas'];
        $options_input = "";

        foreach ($list_empresas as $key => $value) {
            $id = $value['id'];
            $nombre = $value['nombre'];
            $options_input .= <<<HTML
                <option value="$id">$nombre</option>
            HTML;
        }
        $html = <<<HTML
        <!DOCTYPE html>
            <html lang="es">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <title>Sistema de Reconocimiento Facial</title>
                <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
                <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
                <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;700&display=swap" rel="stylesheet">
                <link rel="stylesheet" href="styles.css">
            </head>
            <body>
                

                <div class="container mt-4">
                    <div id="empresa-selection" class="row justify-content-center">
                        <div class="col-md-8 col-lg-6">
                            <div class="card shadow">
                                <div class="card-body">
                                    <h2 class="card-title text-center mb-4">Seleccion de empresa</h2>
                                    <div class="input-group mb-3">
                                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                                        <input type="text" id="searchEmpresa" class="form-control" placeholder="Buscar empresa...">
                                    </div>
                                    <select id="empresaSelect" class="form-select mb-3 consultar_empresas">
                                        <option value="">Seleccionar</option>
                                        $options_input
                                    </select>
                                    <div>
                                        <button id="selectEmpresa" class="btn btn-primary" style="float:right;">
                                            Seleccionar Empresa
                                        </button>
                                    </div>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="loading-message" class="alert alert-info mt-3 text-center" style="display: none;">
                    Cargando datos, por favor espere...
                </div>

                <div id="main-content" class="container mt-4" style="display: none;">
                    <ul class="nav nav-pills nav-fill mb-3" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="reconocimiento-tab" data-bs-toggle="pill" data-bs-target="#reconocimiento" type="button" role="tab" aria-controls="reconocimiento" aria-selected="true">
                                <i class="fas fa-camera me-2"></i>Reconocimiento Facial
                            </button>
                        </li>
                    </ul>
                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="reconocimiento" role="tabpanel" aria-labelledby="reconocimiento-tab">
                            <div class="card shadow">
                                <div class="card-body">
                                    <h2 class="card-title">Reconocimiento Facial</h2>
                                    <div id="camera" class="mb-3">
                                        <video id="video" class="w-100" autoplay muted></video>
                                    </div>
                                    <button id="start-camera" class="btn btn-primary w-100 mb-3">Activar Camara</button>
                                    <div id="recognition-result" class="alert alert-info" style="display: none;"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
                <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.min.js"></script>

            </body>
            </html>
HTML;

        return $html;
    }


    public static function Usuarios($params = '')
    {

        $usuarios = ModelUsuarios::listar_usuarios($params)['data']['tabla_usuarios'];
        $list_empresas = Modelusuarios::consultar_empresas('')['data']['empresas'];
        $array_empresas = array();
        foreach ($list_empresas as $key => $value) {
            $id = $value['id'];
            $nombre = $value['nombre'];
            $array_empresas[$id] = $nombre;
        }

        if (is_array($usuarios) && count($usuarios) > 0) {
            $tbody = "";
            foreach ($usuarios as $key => $value) {
                $usuario_id = $value['d'];
                $nombre_usuario = $value['nombre'];
                $ident_usuario = $value['identidad'];
                $telefono_usuario = $value['telefono'];
                $cardo_usuario = $value['cargo'];
                $codigo_empresa = $value['codigo_empresa'];
                $nombre_empresa = $array_empresas[$codigo_empresa];


                $tbody .= <<<HTML
                 <tr>
                <th scope="row">$usuario_id</th>
                <td>$nombre_usuario</td>
                <td>$ident_usuario</td>
                <td>$telefono_usuario</td>
                <td>$cardo_usuario</td>
                <td>$nombre_empresa</td>
                <td class="text-center">
                    <button class="btn mb-3 py-auto text-white bg-primary" id="$usuario_id" data-bs-toggle="modal" data-bs-target="#exampleModalEditar_$usuario_id">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                        </svg>
                        Editar
                    </button>
                </td>
                <td class="text-center">
                    <button class="btn mb-3 py-auto text-white bg-primary" id="$usuario_id" data-bs-toggle="modal" data-bs-target="#exampleModal_$usuario_id">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash3" viewBox="0 0 16 16">
                        <path d="M6.5 1h3a.5.5 0 0 1 .5.5v1H6v-1a.5.5 0 0 1 .5-.5M11 2.5v-1A1.5 1.5 0 0 0 9.5 0h-3A1.5 1.5 0 0 0 5 1.5v1H1.5a.5.5 0 0 0 0 1h.538l.853 10.66A2 2 0 0 0 4.885 16h6.23a2 2 0 0 0 1.994-1.84l.853-10.66h.538a.5.5 0 0 0 0-1zm1.958 1-.846 10.58a1 1 0 0 1-.997.92h-6.23a1 1 0 0 1-.997-.92L3.042 3.5zm-7.487 1a.5.5 0 0 1 .528.47l.5 8.5a.5.5 0 0 1-.998.06L5 5.03a.5.5 0 0 1 .47-.53Zm5.058 0a.5.5 0 0 1 .47.53l-.5 8.5a.5.5 0 1 1-.998-.06l.5-8.5a.5.5 0 0 1 .528-.47M8 4.5a.5.5 0 0 1 .5.5v8.5a.5.5 0 0 1-1 0V5a.5.5 0 0 1 .5-.5"/>
                        </svg>
                        Eliminar
                    </button>
                </td>
            </tr>

            <div class="modal fade" id="exampleModalEditar_$usuario_id" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">EDITAR</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size:20px; background:none; border:none; color:red;" aria-label="Close">X</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 col-lg-12 col-12 p-4 mx-auto" style="">
                        <form>
                            <div class="row">
                                <div class="mb-3 col-lg-6 col-12">
                                    <label for="nombre" class="form-label" style="font-weight:bold; color:#3B62D1;">Nombre:</label>
                                    <input type="text" class="form-control" id="nombre_$usuario_id" placeholder="" value="$nombre_usuario" style="border: 2px solid #3B62D1; color: #3B62D1;">
                                </div>
                                <div class="mb-3 col-lg-6 col-12">
                                    <label for="telefono" class="form-label" style="font-weight:bold; color:#3B62D1;">Tel&eacute;fono:</label>
                                    <input type="number" min="0" max="10" class="form-control" id="telefono_$usuario_id" placeholder="" value="$telefono_usuario" style="border: 2px solid #3B62D1; color: #3B62D1;">
                                </div><script>
                                        document.getElementById("telefono_$usuario_id").addEventListener("input", function () {
                                            if (this.value.length > 10) {
                                                this.value = this.value.slice(0, 10); // Recorta a 10 dígitos
                                            }
                                        });
                                </script>
                                <div class="mb-3 col-lg-6 col-12">
                                    <label for="cargo" class="form-label" style="font-weight:bold; color:#3B62D1;">Cargo:</label>
                                    <input type="text" class="form-control" id="cargo_$usuario_id" placeholder="" value="$cardo_usuario" style="border: 2px solid #3B62D1; color: #3B62D1;">
                                </div>
                                
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn" id="editar_usuario" onclick="editarUsario('$usuario_id')" style="background:#3B62D1; color:white;">Editar</button>
                </div>
                </div>
            </div>
        </div>

        <div class="modal fade" id="exampleModal_$usuario_id" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">EIMINAR</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" style="font-size:20px; background:none; border:none; color:red;" aria-label="Close">X</button>
                </div>
                <div class="modal-body">
                    <div class="mb-3 col-lg-12 col-12 p-4 mx-auto" style="">
                        <form>
                            <div class="row">
                                <div class="mb-3 col-lg-6 col-12">
                                    <label class="form-label text-center" style="font-weight:bold; color:#3B62D1;">Seguro desea eliminar este usuario?</label>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn" id="eliminar_usuario" onclick="eliminarUsuario('$usuario_id')" style="background:#3B62D1; color:white;">Si,eliminar</button>
                </div>
                </div>
            </div>
        </div>
HTML;
            }
        } else {
            $tbody = <<<HTML
            <tr>
                <td colspan = '8' class="text-center">No se encontraron resultados</td>
            </tr> 
              
HTML;
        }

        $html = <<<HTML
        
        
                    
                    <div class="card shadow mb-4">
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead class="bg-primary text-white">
                                        <tr>
                                            <th>#</th>
                                            <th>Nombre</th>
                                            <th>Identificacion</th>
                                            <th>Telefono</th>
                                            <th>Cargo</th>
                                            <th>Empresa</th>
                                            <th>Editar</th>
                                            <th>Eliminar</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        $tbody
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
HTML;

        return $html;
    }
}
