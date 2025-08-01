<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - Sistema CRUD</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #da2417ff 0%, #b8ac07ff 100%);
            min-height: 100vh;
        }
        .form-card {
            backdrop-filter: blur(10px);
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .form-control {
            border-radius: 15px;
            border: 2px solid #e9ecef;
            padding: 12px 20px;
            transition: all 0.3s ease;
            background: rgba(255, 255, 255, 0.9);
        }
        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
            background: white;
        }
        .form-label {
            font-weight: 600;
            color: #495057;
            margin-bottom: 8px;
        }
        .btn-custom {
            border-radius: 15px;
            padding: 12px 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: none;
        }
        .btn-primary-custom {
            background: linear-gradient(45deg, #007bff, #0056b3);
            color: white;
        }
        .btn-secondary-custom {
            background: linear-gradient(45deg, #6c757d, #495057);
            color: white;
        }
        .btn-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }
        .title-section {
            background: linear-gradient(45deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .icon-large {
            font-size: 3rem;
            margin-bottom: 1rem;
        }
        .input-group-text {
            border-radius: 15px 0 0 15px;
            border: 2px solid #e9ecef;
            border-right: none;
            background: rgba(248, 249, 250, 0.8);
        }
        .input-group .form-control {
            border-radius: 0 15px 15px 0;
            border-left: none;
        }
        .input-group .form-control:focus {
            border-left: none;
        }
        .breadcrumb {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 15px;
            padding: 12px 20px;
        }
        .breadcrumb-item + .breadcrumb-item::before {
            color: rgba(255, 255, 255, 0.7);
        }
        .breadcrumb-item a {
            color: rgba(255, 255, 255, 0.9);
            text-decoration: none;
        }
        .breadcrumb-item.active {
            color: white;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-lg">
        <div class="container">
            <a class="navbar-brand fw-bold" href="../index.html">
                <i class="bi bi-people-fill me-2"></i>
                Sistema CRUD
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="../index.html">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="./crear.php">Usuarios</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../conexion/db.php">Base de Datos</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Breadcrumb -->
    <div class="container mt-3">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="../index.html">
                        <i class="bi bi-house-door me-1"></i>Inicio
                    </a>
                </li>
                <li class="breadcrumb-item active" aria-current="page">
                    <i class="bi bi-person-plus me-1"></i>Crear Usuario
                </li>
            </ol>
        </nav>
    </div>

    <!-- Contenido Principal -->
    <div class="container mt-4">
        <div class="row justify-content-center">
            <div class="col-lg-8 col-xl-6">
                <div class="form-card p-5">
                    <!-- Header del formulario -->
                    <div class="text-center mb-4">
                        <i class="bi bi-person-plus-fill icon-large title-section"></i>
                        <h1 class="display-5 fw-bold title-section mb-2">Crear Nuevo Usuario</h1>
                        <p class="text-muted">Complete el formulario para agregar un nuevo usuario al sistema</p>
                    </div>

                    <!-- Formulario -->
                    <form action="./guardar.php" method="POST" class="needs-validation" novalidate>
                        <div class="row">
                            <!-- Campo Nombre -->
                            <div class="col-12 mb-4">
                                <label for="nombre" class="form-label">
                                    <i class="bi bi-person me-2"></i>Nombre Completo
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-person"></i>
                                    </span>
                                    <input type="text" class="form-control" id="nombre" name="nombre" 
                                           placeholder="Ingrese el nombre completo" required>
                                    <div class="invalid-feedback">
                                        Por favor ingrese un nombre válido.
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Edad -->
                            <div class="col-md-6 mb-4">
                                <label for="edad" class="form-label">
                                    <i class="bi bi-calendar me-2"></i>Edad
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-calendar"></i>
                                    </span>
                                    <input type="number" class="form-control" id="edad" name="edad" 
                                           placeholder="Ej: 25" min="1" max="120" required>
                                    <div class="invalid-feedback">
                                        Por favor ingrese una edad válida (1-120).
                                    </div>
                                </div>
                            </div>

                            <!-- Campo Email -->
                            <div class="col-md-6 mb-4">
                                <label for="email" class="form-label">
                                    <i class="bi bi-envelope me-2"></i>Correo Electrónico
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text">
                                        <i class="bi bi-envelope"></i>
                                    </span>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="usuario@ejemplo.com" required>
                                    <div class="invalid-feedback">
                                        Por favor ingrese un email válido.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Botones de acción -->
                        <div class="d-grid gap-2 d-md-flex justify-content-md-center mt-4">
                            <button type="submit" class="btn btn-primary-custom btn-custom me-md-2">
                                <i class="bi bi-check-circle me-2"></i>
                                Crear Usuario
                            </button>
                            <a href="../index.html" class="btn btn-secondary-custom btn-custom">
                                <i class="bi bi-arrow-left me-2"></i>
                                Volver al Inicio
                            </a>
                        </div>
                    </form>

                    <!-- Información adicional -->
                    <div class="mt-4">
                        <div class="alert alert-info border-0 rounded-4 bg-light" role="alert">
                            <div class="d-flex align-items-center">
                                <i class="bi bi-info-circle-fill text-info me-3" style="font-size: 1.5rem;"></i>
                                <div>
                                    <h6 class="alert-heading mb-1">Información Importante</h6>
                                    <p class="mb-0 small">Todos los campos son obligatorios. Asegúrese de ingresar información válida.</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="mt-5 py-4 bg-dark text-light">
        <div class="container text-center">
            <p class="mb-0">
                <i class="bi bi-code-slash me-2"></i>
                Sistema CRUD de Usuarios © 2025
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Validación del formulario
        (function() {
            'use strict';
            window.addEventListener('load', function() {
                var forms = document.getElementsByClassName('needs-validation');
                var validation = Array.prototype.filter.call(forms, function(form) {
                    form.addEventListener('submit', function(event) {
                        if (form.checkValidity() === false) {
                            event.preventDefault();
                            event.stopPropagation();
                        }
                        form.classList.add('was-validated');
                    }, false);
                });
            }, false);
        })();

        // Animación de focus en los inputs
        document.querySelectorAll('.form-control').forEach(input => {
            input.addEventListener('focus', function() {
                this.parentElement.querySelector('.input-group-text').style.borderColor = '#667eea';
                this.parentElement.querySelector('.input-group-text').style.color = '#667eea';
            });
            
            input.addEventListener('blur', function() {
                this.parentElement.querySelector('.input-group-text').style.borderColor = '#e9ecef';
                this.parentElement.querySelector('.input-group-text').style.color = '#6c757d';
            });
        });
    </script>
</body>
</html>